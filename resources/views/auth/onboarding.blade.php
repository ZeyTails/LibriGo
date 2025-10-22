<x-plain-layout>
  <section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
    <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">
      <div class="relative mx-auto w-full max-w-[984px] bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:h-auto">
        <!-- Décors -->
        <img src="{{ asset('storage/img/Register - haut.svg') }}" alt="" class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy"/>
        <img src="{{ asset('storage/img/Register - bas.svg') }}"  alt="" class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy"/>

        <!-- Logo -->
        <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none" loading="lazy"/>

        <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px] pb-10">
          <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Finaliser votre profil</h1>
          <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">Connecté via Google</p>

          <!-- Avatar + infos -->
          <div class="mt-6 flex flex-col items-center">
            <img src="{{ $google['avatar'] }}" class="h-16 w-16 rounded-full" alt="avatar">
            <div class="mt-2 font-medium text-[#03043A]">{{ $google['name'] }}</div>
            <div class="text-sm text-[#666]">{{ $google['email'] }}</div>
          </div>

          <form method="POST" action="{{ route('onboarding.store') }}" data-turbo="false" class="mt-8 w-full max-w-[840px] px-4 md:px-0 mx-auto">
            @csrf

            <!-- Nom d’utilisateur -->
            <label class="block text-[16px] text-[#666]">Nom d’utilisateur</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                   class="mt-2 block w-full rounded-[10px] border @error('username') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                   placeholder="Choisissez un nom d’utilisateur" />
            @error('username')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror

            <!-- Rôle -->
            <label class="block text-[16px] text-[#666] mt-6">Je suis</label>
            <select id="role" name="role" required
                    class="mt-2 block w-full rounded-[10px] border @error('role') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
              <option value="Student" {{ old('role') === 'Student' ? 'selected' : '' }}>Étudiant</option>
              <option value="Teacher" {{ old('role') === 'Teacher' ? 'selected' : '' }}>Enseignant</option>
            </select>
            @error('role')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror

            <!-- Étudiant -->
            <div id="studentFields" class="mt-6 hidden">
              <label class="block text-[16px] text-[#666]">Parcours (Département)</label>
              <select id="major" name="major"
                      class="mt-2 block w-full rounded-[10px] border @error('major') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                <option value="" disabled {{ old('major') ? '' : 'selected' }}>–</option>
                @foreach ($departments as $dep)
                  <option value="{{ $dep }}" @selected(old('major')===$dep)>{{ $dep }}</option>
                @endforeach
              </select>
              @error('major')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror

              <label class="block text-[16px] text-[#666] mt-6">Niveau</label>
              <select id="level" name="level"
                      class="mt-2 block w-full rounded-[10px] border @error('level') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                <option value="" disabled {{ old('level') ? '' : 'selected' }}>–</option>
                @foreach ($levels as $level)
                  <option value="{{ $level }}" @selected(old('level')===$level)>{{ $level }}</option>
                @endforeach
              </select>
              @error('level')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <!-- Enseignant -->
            <div id="teacherFields" class="mt-6 hidden">
              <label class="block text-[16px] text-[#666]">Départements</label>
              <div x-data="multiSelect({ allOptions: @js($departments), name: 'departments', old: @js(old('departments', [])) })" x-init="init()" x-cloak class="mt-2">
                <div class="flex flex-wrap gap-2">
                  <template x-for="(tag, idx) in selected" :key="idx">
                    <span class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-[#F3F3F3] rounded">
                      <span x-text="tag"></span>
                      <button type="button" @click="remove(idx)" class="text-[#666] hover:text-[#111]">×</button>
                      <input type="hidden" :name="name + '[]'" :value="tag">
                    </span>
                  </template>
                </div>
                <input type="text" x-model="query" @input="filter()"
                       class="mt-2 block w-full rounded-[10px] border border-[#E5E5E5] px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                       placeholder="Rechercher un département…" />
                <ul x-show="isOpen" @click.outside="isOpen=false" class="mt-1 border border-[#E5E5E5] rounded-[10px] max-h-40 overflow-auto bg-white">
                  <template x-for="(opt, i) in filtered" :key="i">
                    <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)" x-text="opt"></li>
                  </template>
                  <li x-show="filtered.length===0" class="px-3 py-2 text-[#666]">Aucun résultat</li>
                </ul>
              </div>
              <x-input-error :messages="$errors->get('departments')" class="mt-2" />
              <x-input-error :messages="$errors->get('departments.*')" class="mt-2" />

              <label class="block text-[16px] text-[#666] mt-6">Spécialisations</label>
              <div x-data="multiSelect({ allOptions: @js($specializations), name: 'specializations', old: @js(old('specializations', [])) })" x-init="init()" x-cloak class="mt-2">
                <div class="flex flex-wrap gap-2">
                  <template x-for="(tag, idx) in selected" :key="idx">
                    <span class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-[#F3F3F3] rounded">
                      <span x-text="tag"></span>
                      <button type="button" @click="remove(idx)" class="text-[#666] hover:text-[#111]">×</button>
                      <input type="hidden" :name="name + '[]'" :value="tag">
                    </span>
                  </template>
                </div>
                <input type="text" x-model="query" @input="filter()"
                       class="mt-2 block w-full rounded-[10px] border border-[#E5E5E5] px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                       placeholder="Rechercher une spécialisation…" />
                <ul x-show="isOpen" @click.outside="isOpen=false" class="mt-1 border border-[#E5E5E5] rounded-[10px] max-h-40 overflow-auto bg-white">
                  <template x-for="(opt, i) in filtered" :key="i">
                    <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)" x-text="opt"></li>
                  </template>
                  <li x-show="filtered.length===0" class="px-3 py-2 text-[#666]">Aucun résultat</li>
                </ul>
              </div>
              <x-input-error :messages="$errors->get('specializations')" class="mt-2" />
              <x-input-error :messages="$errors->get('specializations.*')" class="mt-2" />
            </div>

            <!-- Téléphone -->
            <label class="block text-[16px] text-[#666] mt-6">Téléphone</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                   class="mt-2 block w-full rounded-[10px] border @error('phone') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                   placeholder="Votre numéro (optionnel)" />
            @error('phone')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror

            <!-- Genre -->
            <label class="block text-[16px] text-[#666] mt-6">Genre</label>
            <select id="gender" name="gender" class="mt-2 block w-full rounded-[10px] border @error('gender') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
              <option value="" {{ old('gender') ? '' : 'selected' }}>–</option>
              <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Homme</option>
              <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Femme</option>
            </select>
            @error('gender')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror

            <!-- CTA -->
            <div class="mt-8">
              <button type="submit" class="w-full h-[56px] rounded-full bg-[#66A5C9] text-white text-[20px] font-medium hover:opacity-95">Continuer</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('multiSelect', ({ allOptions, name, old }) => ({
        name,
        all: Array.isArray(allOptions) ? allOptions : [],
        selected: Array.isArray(old) ? old : [],
        query: '',
        filtered: Array.isArray(allOptions) ? allOptions : [],
        isOpen: false,
        init() {
          this.filtered = this.all.filter(o => !this.selected.includes(o));
        },
        filter() {
          const q = this.query.toLowerCase();
          this.filtered = this.all
            .filter(o => o.toLowerCase().includes(q))
            .filter(o => !this.selected.includes(o));
          this.isOpen = true;
        },
        add(opt) {
          if (!this.selected.includes(opt)) this.selected.push(opt);
          this.query = '';
          this.filtered = this.all.filter(o => !this.selected.includes(o));
          this.isOpen = false;
        },
        remove(i) {
          this.selected.splice(i, 1);
          this.filter();
        }
      }));
    });

    // Masqueur Étudiant/Enseignant
    document.addEventListener('DOMContentLoaded', function () {
      const roleSelect = document.getElementById('role');
      const studentFields = document.getElementById('studentFields');
      const teacherFields = document.getElementById('teacherFields');

      function toggleFields() {
        const role = roleSelect.value;
        studentFields.classList.toggle('hidden', role !== 'Student');
        teacherFields.classList.toggle('hidden', role !== 'Teacher');
      }

      roleSelect.addEventListener('change', toggleFields);
      toggleFields();
    });
  </script>
</x-plain-layout>

