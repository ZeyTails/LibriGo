<x-guest-layout>
  <div class="text-center mb-6">
    <img src="{{ $google['avatar'] }}" class="h-16 w-16 rounded-full mx-auto" alt="avatar">
    <div class="mt-2 font-semibold">{{ $google['name'] }}</div>
    <div class="text-sm text-gray-500">{{ $google['email'] }}</div>
  </div>

  <form method="POST" action="{{ route('onboarding.store') }}" data-turbo="false">
    @csrf

    {{-- Nom d’utilisateur --}}
    <div>
      <x-input-label for="username" :value="__('Nom d’utilisateur')" />
      <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus />
      <x-input-error :messages="$errors->get('username')" class="mt-2" />
    </div>

    {{-- Rôle --}}
    <div class="mt-4">
      <x-input-label for="role" :value="__('Je suis')" />
      <select id="role" name="role"
              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
          <option value="Student" {{ old('role') === 'Student' ? 'selected' : '' }}>Étudiant</option>
          <option value="Teacher" {{ old('role') === 'Teacher' ? 'selected' : '' }}>Enseignant</option>
      </select>
      <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    {{-- Champs Étudiant --}}
    <div id="studentFields" class="mt-4 hidden">
      {{-- Parcours (= Département) --}}
      <x-input-label for="major" :value="__('Parcours (Département)')" />
      <select id="major" name="major"
              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          <option value="" disabled {{ old('major') ? '' : 'selected' }}>-- Sélectionner un parcours --</option>
          @foreach ($departments as $dep)
              <option value="{{ $dep }}" @selected(old('major')===$dep)>{{ $dep }}</option>
          @endforeach
      </select>
      <x-input-error :messages="$errors->get('major')" class="mt-2" />

      {{-- Niveau --}}
      <x-input-label for="level" class="mt-4" :value="__('Niveau')" />
      <select id="level" name="level"
              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          <option value="" disabled {{ old('level') ? '' : 'selected' }}>-- Sélectionner un niveau --</option>
          @foreach ($levels as $level)
              <option value="{{ $level }}" @selected(old('level')===$level)>{{ $level }}</option>
          @endforeach
      </select>
      <x-input-error :messages="$errors->get('level')" class="mt-2" />
    </div>

    {{-- Champs Enseignant --}}
    <div id="teacherFields" class="mt-4 hidden">
      {{-- Départements (multi + recherche) --}}
      <x-input-label :value="__('Départements')" />
      <div x-data="multiSelect({
              allOptions: @js($departments),
              name: 'departments',
              old: @js(old('departments', []))
          })"
          x-init="init()"
          class="mt-1"
          x-cloak>
        <div class="flex flex-wrap gap-2">
          <template x-for="(tag, idx) in selected" :key="idx">
            <span class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-gray-100 rounded">
              <span x-text="tag"></span>
              <button type="button" @click="remove(idx)" class="text-gray-500 hover:text-gray-800">×</button>
              <input type="hidden" :name="name + '[]'" :value="tag">
            </span>
          </template>
        </div>

        <input type="text" x-model="query" @input="filter()"
               class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
               placeholder="Rechercher un département…" />

        <ul x-show="isOpen" @click.outside="isOpen=false"
            class="mt-1 border rounded-md max-h-40 overflow-auto bg-white">
          <template x-for="(opt, i) in filtered" :key="i">
            <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)" x-text="opt"></li>
          </template>
          <li x-show="filtered.length===0" class="px-3 py-2 text-gray-500">Aucun résultat</li>
        </ul>
      </div>
      <x-input-error :messages="$errors->get('departments')" class="mt-2" />
      <x-input-error :messages="$errors->get('departments.*')" class="mt-2" />

      {{-- Spécialisations (multi + recherche) --}}
      <x-input-label class="mt-4" :value="__('Spécialisations')" />
      <div x-data="multiSelect({
              allOptions: @js($specializations),
              name: 'specializations',
              old: @js(old('specializations', []))
          })"
          x-init="init()"
          class="mt-1"
          x-cloak>
        <div class="flex flex-wrap gap-2">
          <template x-for="(tag, idx) in selected" :key="idx">
            <span class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-gray-100 rounded">
              <span x-text="tag"></span>
              <button type="button" @click="remove(idx)" class="text-gray-500 hover:text-gray-800">×</button>
              <input type="hidden" :name="name + '[]'" :value="tag">
            </span>
          </template>
        </div>

        <input type="text" x-model="query" @input="filter()"
               class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
               placeholder="Rechercher une spécialisation…" />

        <ul x-show="isOpen" @click.outside="isOpen=false"
            class="mt-1 border rounded-md max-h-40 overflow-auto bg-white">
          <template x-for="(opt, i) in filtered" :key="i">
            <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)" x-text="opt"></li>
          </template>
          <li x-show="filtered.length===0" class="px-3 py-2 text-gray-500">Aucun résultat</li>
        </ul>
      </div>
      <x-input-error :messages="$errors->get('specializations')" class="mt-2" />
      <x-input-error :messages="$errors->get('specializations.*')" class="mt-2" />
    </div>

    {{-- Téléphone --}}
    <div class="mt-4">
      <x-input-label for="phone" :value="__('Téléphone')" />
      <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
      <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    {{-- Genre --}}
    <div class="mt-4">
      <x-input-label for="gender" :value="__('Genre')" />
      <select id="gender" name="gender"
              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="" {{ old('gender') ? '' : 'selected' }}>-- Sélectionner --</option>
        <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Homme</option>
        <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Femme</option>
      </select>
      <x-input-error :messages="$errors->get('gender')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end mt-6">
      <x-primary-button>
        {{ __('Continuer') }}
      </x-primary-button>
    </div>
  </form>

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
</x-guest-layout>
