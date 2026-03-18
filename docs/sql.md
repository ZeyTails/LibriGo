-- ahmadou_kourouma__les_soleils_des_independances.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/ahmadou_kourouma__les_soleils_des_independances.pdf','ahmadou_kourouma__les_soleils_des_independances.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%ahmadou_kourouma_les_soleils_des_independances%';

-- albert_camus__letranger.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/albert_camus__letranger.pdf','albert_camus__letranger.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%albert_camus_letranger%';

-- alexandre_dumas__les_trois_mousquetaires.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/alexandre_dumas__les_trois_mousquetaires.pdf','alexandre_dumas__les_trois_mousquetaires.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%alexandre_dumas_les_trois_mousquetaires%';

-- alexandre_dumas__le_comte_de_monte_cristo.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/alexandre_dumas__le_comte_de_monte_cristo.pdf','alexandre_dumas__le_comte_de_monte_cristo.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%alexandre_dumas_le_comte_de_monte_cristo%';

-- aminata_sow_fall__la_grave_des_battu.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/aminata_sow_fall__la_grave_des_battu.pdf','aminata_sow_fall__la_grave_des_battu.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%aminata_sow_fall_la_grave_des_battu%';

-- anna_todd__after.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/anna_todd__after.pdf','anna_todd__after.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%anna_todd_after%';

-- anne_frank__le_journal_danne_frank.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/anne_frank__le_journal_danne_frank.pdf','anne_frank__le_journal_danne_frank.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%anne_frank_le_journal_danne_frank%';

-- antoine_de_saint_exupery__le_petit_prince.pdf
INSERT INTO books (
    isbn,
    cover,
    title,
    subtitle,
    short_description,
    long_description,
    language,
    category_id,
    genre_id,
    tags,
    publisher,
    author,
    publication_date,
    page_count,
    edition_type,
    publication_city,
    publication_country,
    price,
    discount_price,
    created_at,
    updated_at
)
SELECT
    '9782070612758',
    NULL,
    'Le Petit Prince',
    NULL,
    'Un conte poetique et philosophique devenu un classique de la litterature francaise.',
    'Le Petit Prince raconte la rencontre entre un aviateur et un jeune prince venu d une autre planete, dans un recit sur l amitie, l enfance et le sens de la vie.',
    'fr',
    c.id,
    g.id,
    JSON_ARRAY('classique', 'conte', 'philosophie', 'jeunesse'),
    'Gallimard',
    'Antoine de Saint-Exupery',
    '1943-04-06',
    96,
    'Numerique',
    'New York',
    'Etats-Unis',
    2500,
    1900,
    NOW(),
    NOW()
FROM categories c
JOIN genres g ON g.name = 'Conte / Fable'
WHERE c.name = 'Littérature & Arts'
  AND NOT EXISTS (
      SELECT 1
      FROM books b
      WHERE b.title = 'Le Petit Prince'
        AND b.author = 'Antoine de Saint-Exupery'
  );

INSERT INTO digital_books (book_id,file_format,file_path,original_filename)
SELECT
    b.id,
    'pdf',
    'books/antoine_de_saint_exupery__le_petit_prince.pdf',
    'antoine_de_saint_exupery__le_petit_prince.pdf'
FROM books b
WHERE b.title = 'Le Petit Prince'
  AND b.author = 'Antoine de Saint-Exupery'
  AND NOT EXISTS (
      SELECT 1
      FROM digital_books db
      WHERE db.book_id = b.id
  );

-- arthur_conan_doyle__les_aventures_de_sherlock_holmes.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/arthur_conan_doyle__les_aventures_de_sherlock_holmes.pdf','arthur_conan_doyle__les_aventures_de_sherlock_holmes.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%arthur_conan_doyle_les_aventures_de_sherlock_holmes%';

-- birago_diop__les_contes_damadou_koumba.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/birago_diop__les_contes_damadou_koumba.pdf','birago_diop__les_contes_damadou_koumba.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%birago_diop_les_contes_damadou_koumba%';

-- camara_laye__lenfant_noir.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/camara_laye__lenfant_noir.pdf','camara_laye__lenfant_noir.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%camara_laye_lenfant_noir%';

-- charles_baudelaire__les_fleurs_du_mal.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/charles_baudelaire__les_fleurs_du_mal.pdf','charles_baudelaire__les_fleurs_du_mal.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%charles_baudelaire_les_fleurs_du_mal%';

-- cheikh_hamidou_kane__laventure_ambiue.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/cheikh_hamidou_kane__laventure_ambiue.pdf','cheikh_hamidou_kane__laventure_ambiue.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%cheikh_hamidou_kane_laventure_ambiue%';

-- chinua_achebe__le_monde_seffondre.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/chinua_achebe__le_monde_seffondre.pdf','chinua_achebe__le_monde_seffondre.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%chinua_achebe_le_monde_seffondre%';

-- eckhart_tolle__le_pouvoir_du_moment_present.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/eckhart_tolle__le_pouvoir_du_moment_present.pdf','eckhart_tolle__le_pouvoir_du_moment_present.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%eckhart_tolle_le_pouvoir_du_moment_present%';

-- fatou_diome__le_ventre_de_latlantique.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/fatou_diome__le_ventre_de_latlantique.pdf','fatou_diome__le_ventre_de_latlantique.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%fatou_diome_le_ventre_de_latlantique%';

-- ferdinand_oyono__une_vie_de_boy.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/ferdinand_oyono__une_vie_de_boy.pdf','ferdinand_oyono__une_vie_de_boy.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%ferdinand_oyono_une_vie_de_boy%';

-- fiodor_dostoievski__crime_et_chatiment.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/fiodor_dostoievski__crime_et_chatiment.pdf','fiodor_dostoievski__crime_et_chatiment.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%fiodor_dostoievski_crime_et_chatiment%';

-- francois_rabelais__gargantua.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/francois_rabelais__gargantua.pdf','francois_rabelais__gargantua.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%francois_rabelais_gargantua%';

-- gael_faye__petit_pays.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/gael_faye__petit_pays.pdf','gael_faye__petit_pays.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%gael_faye_petit_pays%';

-- guillaume_apollinaire__alcool.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/guillaume_apollinaire__alcool.pdf','guillaume_apollinaire__alcool.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%guillaume_apollinaire_alcool%';

-- gustave_flaubert__madame_bovary.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/gustave_flaubert__madame_bovary.pdf','gustave_flaubert__madame_bovary.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%gustave_flaubert_madame_bovary%';

-- jacques_asklund__un_tresor_dans_lordinateur.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/jacques_asklund__un_tresor_dans_lordinateur.pdf','jacques_asklund__un_tresor_dans_lordinateur.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%jacques_asklund_un_tresor_dans_lordinateur%';

-- jane_austen__orgueil_et_prejuges.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/jane_austen__orgueil_et_prejuges.pdf','jane_austen__orgueil_et_prejuges.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%jane_austen_orgueil_et_prejuges%';

-- leon_tolstoi__anna_karenine.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/leon_tolstoi__anna_karenine.pdf','leon_tolstoi__anna_karenine.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%leon_tolstoi_anna_karenine%';

-- marguerite_abouet__aya_de_yopougon_tome_1.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/marguerite_abouet__aya_de_yopougon_tome_1.pdf','marguerite_abouet__aya_de_yopougon_tome_1.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%marguerite_abouet_aya_de_yopougon_tome_1%';

-- marguerite_abouet__aya_de_yopougon_tome_2.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/marguerite_abouet__aya_de_yopougon_tome_2.pdf','marguerite_abouet__aya_de_yopougon_tome_2.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%marguerite_abouet_aya_de_yopougon_tome_2%';

-- mariama_ba__une_si_longue_lettre.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/mariama_ba__une_si_longue_lettre.pdf','mariama_ba__une_si_longue_lettre.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%mariama_ba_une_si_longue_lettre%';

-- moliere__lavare.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/moliere__lavare.pdf','moliere__lavare.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%moliere_lavare%';

-- moliere__le_tartuffe.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/moliere__le_tartuffe.pdf','moliere__le_tartuffe.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%moliere_le_tartuffe%';

-- pierre_corneille__le_cid.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/pierre_corneille__le_cid.pdf','pierre_corneille__le_cid.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%pierre_corneille_le_cid%';

-- platon__letat_ou_la_republique.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/platon__letat_ou_la_republique.pdf','platon__letat_ou_la_republique.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%platon_letat_ou_la_republique%';

-- roald_dahl__matilda.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/roald_dahl__matilda.pdf','roald_dahl__matilda.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%roald_dahl_matilda%';

-- stendhal__le_rouge_et_le_noir.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/stendhal__le_rouge_et_le_noir.pdf','stendhal__le_rouge_et_le_noir.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%stendhal_le_rouge_et_le_noir%';

-- victor_hugo__les_miserables.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/victor_hugo__les_miserables.pdf','victor_hugo__les_miserables.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%victor_hugo_les_miserables%';

-- yves_pinguilly__contes_et_legendes_de_la_corne_de_lafrique.pdf
INSERT INTO digital_books (book_id,file_format,file_path,original_filename) SELECT id,'pdf','books/yves_pinguilly__contes_et_legendes_de_la_corne_de_lafrique.pdf','yves_pinguilly__contes_et_legendes_de_la_corne_de_lafrique.pdf' FROM books WHERE REPLACE(LOWER(title),' ','_') LIKE '%yves_pinguilly_contes_et_legendes_de_la_corne_de_lafrique%';

