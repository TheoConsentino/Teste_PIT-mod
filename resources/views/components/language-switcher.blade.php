<div class="relative inline-block text-left">
    <form method="POST" action="{{ route('language.switch') }}" class="inline">
        @csrf
        <select name="language" onchange="this.form.submit()" class="bg-white border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="pt_BR" {{ app()->getLocale() == 'pt_BR' ? 'selected' : '' }}>🇧🇷 Português</option>
            <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>🇺🇸 English</option>
        </select>
    </form>
</div>