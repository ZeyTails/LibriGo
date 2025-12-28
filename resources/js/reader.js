import * as pdfjsLib from 'pdfjs-dist';
import ePub from 'epubjs';
// Vite a besoin du fichier .mjs (build moderne) pour générer une URL vers le worker.
import pdfWorker from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

// Configure the worker to use the bundled asset.
pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorker;

const clamp = (val, min, max) => Math.min(max, Math.max(min, val));

const initEpubReader = (opts) => {
    const {
        root,
        url,
        overlay,
        pageNumEl,
        pageCountEl,
        prevButtons,
        nextButtons,
        zoomButtons,
        fitButton,
        viewModeButton,
        viewModeLabel,
        fullscreenButton,
        zoomLabel,
        progressFetchUrl,
        progressUpdateUrl,
        csrfToken,
        watermarkText,
    } = opts;

    const epubViewport = document.getElementById('epubViewport');
    const epubContainer = document.getElementById('epubContainer');
    if (!epubViewport || !epubContainer) return;
    epubViewport.style.background = '#ffffff';
    epubContainer.style.minHeight = '100%';
    epubContainer.style.height = '100%';
    epubContainer.style.background = '#ffffff';
    epubContainer.style.maxWidth = '1100px';
    epubContainer.style.margin = '0 auto';
    epubContainer.style.padding = '32px 24px 48px';

    // Masque les éléments spécifiques au PDF.
    document.getElementById('pdfViewportContainer')?.classList.add('hidden');
    document.getElementById('singlePageViewport')?.classList.add('hidden');
    document.getElementById('continuousViewport')?.classList.add('hidden');
    epubViewport.classList.remove('hidden');

    // Desactive les contrôles non pertinents pour l'EPUB.
    viewModeButton?.classList.add('hidden');
    viewModeLabel?.classList.add('hidden');
    fitButton?.classList.add('hidden');

    const shouldTrackProgress = Boolean(progressUpdateUrl);
    const epubWatermark = document.getElementById('epubWatermark');
    if (epubWatermark && watermarkText) {
        epubWatermark.textContent = watermarkText;
    }
    const setOverlay = (visible) => overlay?.classList.toggle('hidden', !visible);
    const setError = (msg) => {
        const errorBox = document.getElementById('readerError');
        if (!errorBox) return;
        errorBox.textContent = msg;
        errorBox.classList.remove('hidden');
    };

    let book = null;
    let rendition = null;
    let pageNum = 1;
    let pageCount = 0;
    let locationsReady = false;
    let zoomFactor = 1;
    let desiredStartPage = 1;
    let lastProgressSentAt = performance.now();
    let progressSaveTimer = null;
    let periodicProgressInterval = null;

    const updateZoomLabel = () => {
        if (zoomLabel) {
            zoomLabel.textContent = `${Math.round(zoomFactor * 100)}%`;
        }
    };

    const updatePageUi = () => {
        if (pageNumEl) pageNumEl.textContent = String(pageNum);
        if (pageCountEl) pageCountEl.textContent = pageCount ? String(pageCount) : '?';
    };

    const loadInitialProgress = async () => {
        if (!progressFetchUrl) return;
        try {
            const response = await fetch(progressFetchUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!response.ok) return;
            const json = await response.json();
            const data = json?.data;
            if (!data) return;
            if (typeof data.current_page === 'number') {
                desiredStartPage = data.current_page;
            }
            const savedZoom = parseFloat(data.metadata?.zoom);
            if (!Number.isNaN(savedZoom)) {
                zoomFactor = clamp(savedZoom, 0.75, 2);
                updateZoomLabel();
            }
        } catch (err) {
            console.error('Reading progress fetch failed', err);
        }
    };

    const buildProgressPayload = (percentage = null) => {
        if (!shouldTrackProgress) return null;
        const now = performance.now();
        const delta = Math.max(0, now - lastProgressSentAt);
        const resolvedPercentage = percentage ?? (pageCount ? (pageNum / pageCount) * 100 : 0);
        return {
            current_page: pageNum,
            page_count: pageCount,
            percentage: Number(resolvedPercentage.toFixed(3)),
            status: pageCount > 0 && pageNum >= pageCount ? 'completed' : 'in_progress',
            session_time_ms: Math.round(delta),
            metadata: {
                view_mode: 'continuous',
                zoom: Number(zoomFactor.toFixed(3)),
            },
        };
    };

    const sendProgress = async (force = false, percentage = null) => {
        if (!shouldTrackProgress || !progressUpdateUrl) return;
        const payload = buildProgressPayload(percentage);
        if (!payload) return;
        try {
            const response = await fetch(progressUpdateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
                credentials: 'same-origin',
                keepalive: force,
            });
            if (response.ok) {
                lastProgressSentAt = performance.now();
            }
        } catch (err) {
            console.error('Progress save error', err);
        }
    };

    const scheduleProgressSave = () => {
        if (!shouldTrackProgress) return;
        clearTimeout(progressSaveTimer);
        progressSaveTimer = setTimeout(() => sendProgress(false), 1000);
    };

    const start = async () => {
        setOverlay(true);
        await loadInitialProgress();
        try {
            // Préflight: si l'URL signée ne répond pas, on affiche l'erreur tout de suite.
            const headResp = await fetch(url, {
                method: 'HEAD',
                credentials: 'include',
            });
            if (!headResp.ok) {
                throw new Error(`EPUB stream unavailable (${headResp.status})`);
            }

            // Force EPUB.js à traiter le flux comme une archive EPUB (pas un dossier extrait).
            book = ePub(url, { requestCredentials: 'include', openAs: 'epub' });
            rendition = book.renderTo(epubContainer, {
                width: '100%',
                height: '100%',
            });
            const themeCss = `
                body {
                    color: #111827 !important;
                    background: #ffffff !important;
                    line-height: 1.6 !important;
                    font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
                }
                a { color: #2563eb !important; text-decoration: none !important; }
                img { max-width: 100% !important; height: auto !important; }
            `;
            rendition.themes.register('libri', themeCss);
            rendition.themes.select('libri');
            rendition.themes.fontSize(`${Math.round(zoomFactor * 100)}%`);
            await rendition.display();
            rendition.on('rendered', (_section, view) => {
                try {
                    const docEl = view?.document?.documentElement;
                    const bodyEl = view?.document?.body;
                    if (docEl) {
                        docEl.style.background = '#ffffff';
                        docEl.style.color = '#111827';
                        docEl.style.minHeight = '100%';
                    }
                    if (bodyEl) {
                        bodyEl.style.background = '#ffffff';
                        bodyEl.style.color = '#111827';
                        bodyEl.style.minHeight = '100%';
                    }
                } catch (e) {
                    console.warn('Unable to enforce EPUB styles', e);
                }
            });

            rendition.on('relocated', (location) => {
                if (locationsReady) {
                    const loc = Math.max(1, book.locations.locationFromCfi(location.start.cfi));
                    pageNum = loc;
                    const percentage = book.locations.percentageFromCfi(location.start.cfi) * 100;
                    updatePageUi();
                    sendProgress(false, percentage);
                } else {
                    updatePageUi();
                    scheduleProgressSave();
                }
            });

            await book.ready;
            await book.locations.generate(1600);
            locationsReady = true;
            pageCount = book.locations.length() || 0;
            if (desiredStartPage > 1 && pageCount > 0) {
                const startCfi = book.locations.cfiFromLocation(Math.min(desiredStartPage, pageCount));
                if (startCfi) {
                    await rendition.display(startCfi);
                }
            }
            updatePageUi();
            if (shouldTrackProgress) {
                scheduleProgressSave();
                periodicProgressInterval = window.setInterval(() => sendProgress(false), 60000);
            }
        } catch (err) {
            console.error('EPUB rendering failed', err);
            setError("Impossible de charger ce livre. Le lien a peut-être expiré.");
        } finally {
            setOverlay(false);
        }
    };

    const onPrev = () => rendition?.prev();
    const onNext = () => rendition?.next();
    const onZoom = (dir) => {
        const factor = dir === 'in' ? 1.1 : 1 / 1.1;
        zoomFactor = clamp(zoomFactor * factor, 0.75, 2);
        rendition?.themes.fontSize(`${Math.round(zoomFactor * 100)}%`);
        updateZoomLabel();
        scheduleProgressSave();
    };
    const resetZoom = () => {
        zoomFactor = 1;
        rendition?.themes.fontSize('100%');
        updateZoomLabel();
        scheduleProgressSave();
    };

    prevButtons.forEach((btn) => btn.addEventListener('click', onPrev));
    nextButtons.forEach((btn) => btn.addEventListener('click', onNext));
    zoomButtons.forEach((btn) => btn.addEventListener('click', () => onZoom(btn.getAttribute('data-zoom'))));
    fitButton?.addEventListener('click', resetZoom);
    viewModeButton?.setAttribute('disabled', 'true');
    fullscreenButton?.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            root?.requestFullscreen?.().catch((err) => console.error('Fullscreen failed', err));
        } else {
            document.exitFullscreen?.().catch((err) => console.error('Exit fullscreen failed', err));
        }
    });

    if (shouldTrackProgress) {
        window.addEventListener('beforeunload', () => sendProgress(true));
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden') {
                sendProgress(true);
            }
        });
    }

    document.addEventListener('contextmenu', (e) => e.preventDefault());
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && ['s', 'S', 'p', 'P'].includes(e.key)) {
            e.preventDefault();
        }
    });

    updateZoomLabel();
    updatePageUi();
    start();
};

const initReader = () => {
    const root = document.querySelector('[data-pdf-reader]');
    if (!root) return;
    if (root.dataset.supportsInline !== '1') return;

    const format = (root.dataset.fileFormat || 'pdf').toLowerCase();
    const url = root.dataset.streamUrl || '';
    if (!url) return;

    const overlay = document.getElementById('readerOverlay');
    const pageNumEl = document.getElementById('pageNum');
    const pageCountEl = document.getElementById('pageCount');
    const prevButtons = document.querySelectorAll('[data-page-nav="prev"]');
    const nextButtons = document.querySelectorAll('[data-page-nav="next"]');
    const errorBox = document.getElementById('readerError');
    const zoomButtons = document.querySelectorAll('[data-zoom]');
    const fitButton = document.getElementById('fitWidthButton');
    const viewModeButton = document.getElementById('viewModeButton');
    const viewModeLabel = document.getElementById('viewModeLabel');
    const fullscreenButton = document.getElementById('fullscreenButton');
    const zoomLabel = document.getElementById('zoomLabel');
    const scrollContainer = document.getElementById('pdfViewportContainer');
    const watermarkText = scrollContainer?.dataset.watermark || '';
    const toolbar = document.getElementById('readerToolbar');
    const footer = document.getElementById('readerFooter');
    const progressFetchUrl = root.dataset.progressFetchUrl || '';
    const progressUpdateUrl = root.dataset.progressUpdateUrl || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const shouldTrackProgress = Boolean(progressUpdateUrl);

    if (format === 'epub') {
        initEpubReader({
            root,
            url,
            overlay,
            pageNumEl,
            pageCountEl,
            prevButtons,
            nextButtons,
            zoomButtons,
            fitButton,
            viewModeButton,
            viewModeLabel,
            fullscreenButton,
            zoomLabel,
            progressFetchUrl,
            progressUpdateUrl,
            csrfToken,
            watermarkText,
        });
        return;
    }

    let activeCanvas = document.getElementById('pdfCanvas');
    let bufferCanvas = document.getElementById('pdfCanvasBuffer');
    const singlePageViewport = document.getElementById('singlePageViewport');
    const singleTextLayer = document.getElementById('pdfTextLayer');
    const continuousViewport = document.getElementById('continuousViewport');
    if (!activeCanvas || !scrollContainer || !singlePageViewport || !singleTextLayer) return;

    let pdfDoc = null;
    let pageNum = 1;
    let baseScale = 1; // scale used for rendering
    let zoomFactor = 1;
    let rendering = false;
    let queuedRender = null;
    let isContinuous = false;
    const pageMetrics = new Map();
    const continuousPages = new Map();
    let continuousRenderPromise = null;
    let continuousRenderQueued = false;
    let continuousRenderLastOptions = null;
    let isSpacePressed = false;
    let isPanning = false;
    const panStart = { x: 0, y: 0, scrollLeft: 0, scrollTop: 0 };
    let suppressScrollPageUpdate = false;
    let scrollUpdateTimeout = null;
    let fullscreenUiTimeout = null;
    let desiredStartPage = 1;
    let desiredViewMode = null;
    let desiredZoomFactor = null;
    let lastProgressSentAt = performance.now();
    let progressSaveTimer = null;
    let periodicProgressInterval = null;

    const updateZoomLabel = () => {
        if (zoomLabel) {
            zoomLabel.textContent = `${Math.round(zoomFactor * 100)}%`;
        }
    };

    const setUiHidden = (hidden) => {
        [toolbar, footer].forEach((el) => {
            if (!el) return;
            el.classList.toggle('reader-ui-hidden', hidden);
        });
    };

    const scheduleFullscreenUiHide = () => {
        if (document.fullscreenElement !== root) return;
        clearTimeout(fullscreenUiTimeout);
        fullscreenUiTimeout = setTimeout(() => {
            setUiHidden(true);
        }, 2000);
    };

    const showUiAndReschedule = () => {
        clearTimeout(fullscreenUiTimeout);
        setUiHidden(false);
        if (document.fullscreenElement === root) {
            scheduleFullscreenUiHide();
        }
    };

    const setOverlay = (visible) => overlay?.classList.toggle('hidden', !visible);

    const setError = (msg) => {
        if (!errorBox) return;
        errorBox.textContent = msg;
        errorBox.classList.remove('hidden');
    };

    const storePageMetrics = (num, page) => {
        if (pageMetrics.has(num)) return;
        const natural = page.getViewport({ scale: 1 });
        pageMetrics.set(num, { width: natural.width, height: natural.height });
    };

    const ensurePageMetrics = async (num) => {
        if (pageMetrics.has(num)) {
            return pageMetrics.get(num);
        }
        if (!pdfDoc) return null;
        try {
            const page = await pdfDoc.getPage(num);
            storePageMetrics(num, page);
            page.cleanup?.();
            return pageMetrics.get(num);
        } catch (err) {
            console.error('Unable to compute page metrics', err);
            return null;
        }
    };

    const recomputeBaseScale = async () => {
        if (!pdfDoc) return;
        try {
            const page = await pdfDoc.getPage(pageNum);
            // Taille d'origine : on rend à l'échelle 1 (pas de fit largeur).
            baseScale = 1;
            page.cleanup?.();
        } catch (err) {
            console.error('Base scale calc failed', err);
        }
    };

    const loadInitialProgress = async () => {
        if (!progressFetchUrl) return;
        try {
            const response = await fetch(progressFetchUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!response.ok) return;
            const json = await response.json();
            const data = json?.data;
            if (!data) return;
            if (typeof data.current_page === 'number') {
                desiredStartPage = data.current_page;
            }
            const viewMode = data.metadata?.view_mode;
            if (typeof viewMode === 'string') {
                desiredViewMode = viewMode;
            }
            const savedZoom = parseFloat(data.metadata?.zoom);
            if (!Number.isNaN(savedZoom)) {
                desiredZoomFactor = savedZoom;
            }
        } catch (err) {
            console.error('Reading progress fetch failed', err);
        }
    };

    const buildProgressPayload = () => {
        if (!pdfDoc) return null;
        const now = performance.now();
        const delta = Math.max(0, now - lastProgressSentAt);
        return {
            current_page: pageNum,
            page_count: pdfDoc.numPages,
            percentage: Number(((pageNum / pdfDoc.numPages) * 100).toFixed(3)),
            status: pageNum >= pdfDoc.numPages ? 'completed' : 'in_progress',
            session_time_ms: Math.round(delta),
            metadata: {
                view_mode: isContinuous ? 'continuous' : 'single',
                zoom: Number(zoomFactor.toFixed(3)),
            },
        };
    };

    const sendProgress = async (force = false) => {
        if (!shouldTrackProgress || !pdfDoc || !progressUpdateUrl) return;
        const payload = buildProgressPayload();
        if (!payload) return;
        try {
            const response = await fetch(progressUpdateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
                credentials: 'same-origin',
                keepalive: force,
            });
            if (response.ok) {
                lastProgressSentAt = performance.now();
            } else {
                console.warn('Progress save failed', response.status);
            }
        } catch (err) {
            console.error('Progress save error', err);
        }
    };

    const scheduleProgressSave = () => {
        if (!shouldTrackProgress) return;
        clearTimeout(progressSaveTimer);
        progressSaveTimer = setTimeout(() => {
            sendProgress();
        }, 1000);
    };

    const initialProgressPromise = loadInitialProgress();

    const ensureBufferCanvas = () => {
        if (bufferCanvas) return;
        bufferCanvas = document.getElementById('pdfCanvasBuffer');
        if (!bufferCanvas) {
            bufferCanvas = document.createElement('canvas');
            bufferCanvas.id = 'pdfCanvasBuffer';
            bufferCanvas.className = 'hidden';
            const watermarkEl = document.getElementById('readerWatermark');
            if (watermarkEl && watermarkEl.parentElement === singlePageViewport) {
                singlePageViewport.insertBefore(bufferCanvas, watermarkEl);
            } else {
                singlePageViewport?.appendChild(bufferCanvas);
            }
        }
        bufferCanvas.classList.add('hidden');
    };

    const swapActiveCanvas = () => {
        if (!bufferCanvas) return;
        const previousActive = activeCanvas;
        previousActive.classList.add('hidden');
        bufferCanvas.classList.remove('hidden');
        previousActive.id = 'pdfCanvasBuffer';
        bufferCanvas.id = 'pdfCanvas';
        activeCanvas = bufferCanvas;
        bufferCanvas = previousActive;
    };
    const renderTextLayer = async (page, viewport, container) => {
        if (!container) return;
        container.innerHTML = '';
        container.style.width = `${viewport.width}px`;
        container.style.height = `${viewport.height}px`;
        const textContent = await page.getTextContent();
        textContent.items.forEach((item) => {
            const span = document.createElement('span');
            span.textContent = item.str;
            span.style.position = 'absolute';
            span.style.whiteSpace = 'pre';
            span.style.cursor = 'text';
            const tx = pdfjsLib.Util.transform(viewport.transform, item.transform);
            span.style.transform = `matrix(${tx[0]}, ${tx[1]}, ${tx[2]}, ${tx[3]}, ${tx[4]}, ${tx[5]})`;
            span.style.transformOrigin = '0% 0%';
            span.style.fontSize = `${Math.hypot(tx[2], tx[3])}px`;
            span.dataset.fontName = item.fontName || '';
            container.appendChild(span);
        });
    };

    const renderIntoCanvas = async (num, canvasEl, textLayerEl) => {
        const page = await pdfDoc.getPage(num);
        storePageMetrics(num, page);
        const viewport = page.getViewport({ scale: baseScale * zoomFactor });
        const deviceScale = window.devicePixelRatio || 1;
        const outputScale = Math.min(Math.max(deviceScale, 1.5), 3);
        const ctx = canvasEl.getContext('2d');
        canvasEl.width = Math.floor(viewport.width * outputScale);
        canvasEl.height = Math.floor(viewport.height * outputScale);
        canvasEl.style.width = `${viewport.width}px`;
        canvasEl.style.height = `${viewport.height}px`;
        const transform = outputScale !== 1 ? [outputScale, 0, 0, outputScale, 0, 0] : null;
        await page.render({ canvasContext: ctx, viewport, transform }).promise;
        if (textLayerEl) {
            await renderTextLayer(page, viewport, textLayerEl);
        }
        page.cleanup?.();
    };

    const renderPage = async (num, options = {}) => {
        const { resetScroll = true, showOverlay = true } = options;
        if (!pdfDoc) return;
        rendering = true;
        if (showOverlay) setOverlay(true);
        try {
            ensureBufferCanvas();
            const targetCanvas = bufferCanvas || activeCanvas;
            await renderIntoCanvas(num, targetCanvas, singleTextLayer);
            pageNum = num;
            pageNumEl.textContent = String(num);
            if (resetScroll) {
                scrollContainer.scrollTo({ top: 0, left: 0 });
            }
            swapActiveCanvas();
        } catch (err) {
            setError('Erreur lors du rendu de la page.');
            console.error(err);
        } finally {
            if (showOverlay) setOverlay(false);
            rendering = false;
            if (queuedRender !== null) {
                const next = queuedRender;
                queuedRender = null;
                renderPage(next.num, next.options);
            }
        }
    };

    const queueRender = (num, options = {}) => {
        const { resetScroll = true, showOverlay = true } = options;
        const normalizedOptions = { resetScroll, showOverlay };
        if (rendering) {
            queuedRender = { num, options: normalizedOptions };
        } else {
            renderPage(num, normalizedOptions);
        }
    };

    const ensureContinuousStructure = () => {
        if (!continuousViewport || !pdfDoc) return;
        if (continuousPages.size === pdfDoc.numPages) return;
        continuousPages.clear();
        continuousViewport.innerHTML = '';
        for (let i = 1; i <= pdfDoc.numPages; i += 1) {
            const wrapper = document.createElement('div');
            wrapper.dataset.page = String(i);
            wrapper.className = 'relative inline-block w-full max-w-5xl';
            const canvasEl = document.createElement('canvas');
            canvasEl.className = 'block mx-auto';
            wrapper.appendChild(canvasEl);
            const textLayer = document.createElement('div');
            textLayer.className = 'pdf-text-layer absolute inset-0';
            wrapper.appendChild(textLayer);
            if (watermarkText) {
                const mark = document.createElement('div');
                mark.className = 'pointer-events-none absolute inset-0 flex items-center justify-center text-[#ffffff1f] text-4xl sm:text-5xl font-semibold tracking-wide rotate-[-16deg] select-none';
                mark.textContent = watermarkText;
                wrapper.appendChild(mark);
            }
            continuousViewport.appendChild(wrapper);
            continuousPages.set(i, { wrapper, canvas: canvasEl, textLayer });
        }
    };

    const renderContinuousDocument = (options = {}) => {
        const { showOverlay = true } = options;
        if (!isContinuous || !pdfDoc || !continuousViewport) return Promise.resolve();
        ensureContinuousStructure();
        if (continuousRenderPromise) {
            continuousRenderQueued = true;
            continuousRenderLastOptions = options;
            return continuousRenderPromise;
        }
        continuousRenderPromise = (async () => {
            if (showOverlay) setOverlay(true);
            try {
                for (let i = 1; i <= pdfDoc.numPages; i += 1) {
                    const slot = continuousPages.get(i);
                    if (!slot) continue;
                    await renderIntoCanvas(i, slot.canvas, slot.textLayer);
                }
            } catch (err) {
                console.error('Continuous render failed', err);
                setError('Erreur lors du rendu continu.');
            } finally {
                if (showOverlay) setOverlay(false);
            }
        })().finally(() => {
            continuousRenderPromise = null;
            if (continuousRenderQueued) {
                continuousRenderQueued = false;
                const nextOptions = continuousRenderLastOptions || {};
                continuousRenderLastOptions = null;
                renderContinuousDocument(nextOptions);
            }
        });
        return continuousRenderPromise;
    };

    const scrollToContinuousPage = (num, behavior = 'smooth') => {
        if (!scrollContainer || !continuousViewport) return;
        const slot = continuousViewport.querySelector(`[data-page="${num}"]`);
        if (!slot) return;
        const containerRect = scrollContainer.getBoundingClientRect();
        const slotRect = slot.getBoundingClientRect();
        const offset = slotRect.top - containerRect.top + scrollContainer.scrollTop;
        suppressScrollPageUpdate = true;
        scrollContainer.scrollTo({ top: offset, behavior });
        const settleDelay = behavior === 'smooth' ? 450 : 0;
        setTimeout(() => {
            suppressScrollPageUpdate = false;
            syncContinuousPageFromScroll(true);
        }, settleDelay);
    };

    const updateViewModeUI = () => {
        if (!viewModeButton) return;
        viewModeButton.setAttribute('aria-pressed', isContinuous ? 'true' : 'false');
        viewModeButton.classList.toggle('bg-white/20', isContinuous);
        if (viewModeLabel) {
            const singleLabel = viewModeButton.dataset.singleLabel || 'Vue simple';
            const continuousLabel = viewModeButton.dataset.continuousLabel || 'Vue continue';
            viewModeLabel.textContent = isContinuous ? singleLabel : continuousLabel;
        }
    };

    const setViewMode = async (mode) => {
        if (!pdfDoc) return;
        const shouldBeContinuous = mode === 'continuous';
        if (shouldBeContinuous === isContinuous) return;
        isContinuous = shouldBeContinuous;
        singlePageViewport?.classList.toggle('hidden', isContinuous);
        continuousViewport?.classList.toggle('hidden', !isContinuous);
        updateViewModeUI();
        if (isContinuous) {
            ensureContinuousStructure();
            await renderContinuousDocument({ showOverlay: false });
            scrollToContinuousPage(pageNum, 'auto');
        } else {
            queueRender(pageNum, { resetScroll: false, showOverlay: false });
        }
        scheduleProgressSave();
    };

    const rerenderForCurrentMode = (options = {}) => {
        if (isContinuous) {
            renderContinuousDocument(options);
        } else {
            queueRender(pageNum, options);
        }
    };

    const applyFitWidth = async () => {
        if (!pdfDoc) return;
        const metrics = await ensurePageMetrics(pageNum);
        if (!metrics) return;
        const availableWidth = Math.max(scrollContainer.clientWidth - 32, 100);
        zoomFactor = clamp(availableWidth / metrics.width, 0.35, 4);
        updateZoomLabel();
        rerenderForCurrentMode({ resetScroll: true, showOverlay: false });
        scheduleProgressSave();
    };

    const toggleFullscreen = () => {
        if (!document.fullscreenElement) {
            root?.requestFullscreen?.().catch((err) => console.error('Fullscreen failed', err));
        } else {
            document.exitFullscreen?.().catch((err) => console.error('Exit fullscreen failed', err));
        }
    };

    const updateFullscreenState = () => {
        if (!fullscreenButton) return;
        const active = document.fullscreenElement === root;
        fullscreenButton.setAttribute('aria-pressed', active ? 'true' : 'false');
        fullscreenButton.classList.toggle('bg-white/20', active);
        root.classList.toggle('reader-fullscreen', active);
        if (active) {
            showUiAndReschedule();
        } else {
            clearTimeout(fullscreenUiTimeout);
            setUiHidden(false);
        }
    };

    const changePage = (target, options = {}) => {
        if (!pdfDoc) return;
        pageNum = target;
        pageNumEl.textContent = String(target);
        if (isContinuous) {
            scrollToContinuousPage(target, options.behavior || 'smooth');
        } else {
            queueRender(target, options);
        }
        scheduleProgressSave();
    };

    const syncContinuousPageFromScroll = (force = false) => {
        if (!isContinuous || !continuousViewport || suppressScrollPageUpdate) return;
        if (!force && rendering) return;
        const containerRect = scrollContainer.getBoundingClientRect();
        let closestPage = pageNum;
        let closestDelta = Number.POSITIVE_INFINITY;
        continuousPages.forEach((slot, num) => {
            if (!slot?.wrapper) return;
            const rect = slot.wrapper.getBoundingClientRect();
            const delta = Math.abs(rect.top - containerRect.top);
            if (delta < closestDelta) {
                closestDelta = delta;
                closestPage = num;
            }
        });
        if (closestPage !== pageNum) {
            pageNum = closestPage;
            pageNumEl.textContent = String(pageNum);
            scheduleProgressSave();
        }
    };

    const onPrev = () => {
        if (!pdfDoc || pageNum <= 1) return;
        changePage(pageNum - 1);
    };
    const onNext = () => {
        if (!pdfDoc || !pageCountEl) return;
        if (pageNum >= pdfDoc.numPages) return;
        changePage(pageNum + 1);
    };

    const onZoom = (dir) => {
        const factor = dir === 'in' ? 1.1 : 1 / 1.1; // proche du comportement Firefox
        zoomFactor = clamp(zoomFactor * factor, 0.35, 4);
        updateZoomLabel();
        rerenderForCurrentMode({ resetScroll: false, showOverlay: false });
        scheduleProgressSave();
    };

    const handleResize = (() => {
        let to = null;
        return () => {
            clearTimeout(to);
            to = setTimeout(async () => {
                await recomputeBaseScale();
                rerenderForCurrentMode({ resetScroll: false, showOverlay: false });
            }, 160);
        };
    })();

    const start = async () => {
        try {
            pdfDoc = await pdfjsLib.getDocument({ url, withCredentials: true }).promise;
            await initialProgressPromise;
            pageCountEl.textContent = String(pdfDoc.numPages);
            pageMetrics.clear();
            continuousPages.clear();
            if (continuousViewport) {
                continuousViewport.innerHTML = '';
                continuousViewport.classList.add('hidden');
            }
            singlePageViewport?.classList.remove('hidden');
            isContinuous = false;
            updateViewModeUI();
            await recomputeBaseScale();
            if (typeof desiredZoomFactor === 'number' && !Number.isNaN(desiredZoomFactor)) {
                zoomFactor = clamp(desiredZoomFactor, 0.35, 4);
            }
            updateZoomLabel();
            const startPage = Math.min(Math.max(desiredStartPage, 1), pdfDoc.numPages);
            pageNum = startPage;
            pageNumEl.textContent = String(startPage);
            await renderPage(pageNum);
            if (desiredViewMode === 'continuous') {
                await setViewMode('continuous');
            }
            if (shouldTrackProgress) {
                scheduleProgressSave();
                periodicProgressInterval = window.setInterval(() => sendProgress(), 60000);
            }
        } catch (err) {
            setError('Impossible de charger ce livre. Le lien a peut-être expiré.');
            console.error(err);
            setOverlay(false);
        }
    };

    const updatePanCursor = () => {
        if (isPanning) {
            scrollContainer.style.cursor = 'grabbing';
        } else if (isSpacePressed) {
            scrollContainer.style.cursor = 'grab';
        } else {
            scrollContainer.style.cursor = 'default';
        }
    };

    const isTypingTarget = (el) => {
        if (!el) return false;
        if (el instanceof HTMLElement) {
            return el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.isContentEditable;
        }
        return false;
    };

    const startPan = (event) => {
        if (!isSpacePressed || event.button !== 0) return;
        event.preventDefault();
        isPanning = true;
        panStart.x = event.clientX;
        panStart.y = event.clientY;
        panStart.scrollLeft = scrollContainer.scrollLeft;
        panStart.scrollTop = scrollContainer.scrollTop;
        updatePanCursor();
    };

    const panMove = (event) => {
        if (!isPanning) return;
        event.preventDefault();
        const dx = event.clientX - panStart.x;
        const dy = event.clientY - panStart.y;
        scrollContainer.scrollLeft = panStart.scrollLeft - dx;
        scrollContainer.scrollTop = panStart.scrollTop - dy;
    };

    const stopPan = () => {
        if (!isPanning) return;
        isPanning = false;
        updatePanCursor();
    };

    prevButtons.forEach((btn) => btn.addEventListener('click', onPrev));
    nextButtons.forEach((btn) => btn.addEventListener('click', onNext));
    zoomButtons.forEach((btn) => {
        btn.addEventListener('click', () => onZoom(btn.getAttribute('data-zoom')));
    });
    fitButton?.addEventListener('click', applyFitWidth);
    viewModeButton?.addEventListener('click', () => setViewMode(isContinuous ? 'single' : 'continuous'));
    fullscreenButton?.addEventListener('click', toggleFullscreen);
    document.addEventListener('fullscreenchange', updateFullscreenState);
    updateFullscreenState();
    root?.addEventListener('click', () => {
        if (document.fullscreenElement === root) {
            showUiAndReschedule();
        }
    });
    root?.addEventListener('mousemove', (e) => {
        if (document.fullscreenElement !== root) return;
        const threshold = Math.max(window.innerHeight * 0.15, 90);
        const fromTop = e.clientY;
        const fromBottom = window.innerHeight - e.clientY;
        if (fromTop <= threshold || fromBottom <= threshold) {
            showUiAndReschedule();
        }
    });
    window.addEventListener('resize', handleResize);
    // Zoom souris type Firefox (Ctrl/Cmd + molette)
    window.addEventListener('wheel', (e) => {
        if (!(e.ctrlKey || e.metaKey)) return;
        e.preventDefault();
        const delta = e.deltaY;
        if (delta < 0) onZoom('in');
        else if (delta > 0) onZoom('out');
    }, { passive: false });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && ['s', 'S', 'p', 'P'].includes(e.key)) {
            e.preventDefault();
        }
    });
    document.addEventListener('keydown', (e) => {
        if (isTypingTarget(e.target)) return;
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            onPrev();
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            onNext();
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.code !== 'Space' || e.repeat || isTypingTarget(e.target)) return;
        e.preventDefault();
        isSpacePressed = true;
        updatePanCursor();
    });
    document.addEventListener('keyup', (e) => {
        if (e.code !== 'Space') return;
        isSpacePressed = false;
        stopPan();
        updatePanCursor();
    });
    scrollContainer.addEventListener('scroll', () => {
        if (!isContinuous || suppressScrollPageUpdate) return;
        clearTimeout(scrollUpdateTimeout);
        scrollUpdateTimeout = setTimeout(() => {
            syncContinuousPageFromScroll();
        }, 120);
    });
    scrollContainer.addEventListener('mousedown', startPan);
    document.addEventListener('mousemove', panMove);
    document.addEventListener('mouseup', stopPan);
    window.addEventListener('blur', () => {
        isSpacePressed = false;
        stopPan();
        updatePanCursor();
    });
    if (shouldTrackProgress) {
        window.addEventListener('beforeunload', () => {
            sendProgress(true);
        });
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden') {
                sendProgress(true);
            }
        });
    }
    document.addEventListener('contextmenu', (e) => e.preventDefault());

    start();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initReader, { once: true });
} else {
    initReader();
}
