<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create New Ticket
            </h2>

            <x-primary-button onclick="window.location='{{ route('tickets.index') }}'">
             Back to tickets
        </x-primary-button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">

                <!-- Form Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
                    <h3 class="text-lg font-semibold text-white">Ticket Details</h3>
                    <p class="text-blue-100 text-sm mt-1">Please provide information about your issue</p>
                </div>

                <!-- Form Body -->
                <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">

                    @csrf

                    <!-- Subject Field -->
                    <div>
                        <x-input-label for="subject" class="text-sm font-semibold text-gray-700 mb-2">
                            Subject <span class="text-red-500">*</span>
                        </x-input-label>
                        <x-text-input
                            id="subject"
                            name="subject"
                            type="text"
                            class="w-full px-4 py-3 text-gray-900 placeholder-gray-400"
                            :value="old('subject')"
                            placeholder="Brief summary of your issue"
                            required />
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <!-- Description Field -->
                    <div>
                        <x-input-label for="description" class="text-sm font-semibold text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </x-input-label>
                        <x-textarea-input
                            id="description"
                            name="description"
                            class="w-full px-4 py-3 text-gray-900 placeholder-gray-400 min-h-[150px] resize-y"
                            placeholder="Provide detailed information about your issue..."
                            required>{{ old('description') }}</x-textarea-input>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Priority Field -->
                    <div>
                        <x-input-label for="priority" class="text-sm font-semibold text-gray-700 mb-2">
                            Priority <span class="text-red-500">*</span>
                        </x-input-label>
                        <x-select-input
                            id="priority"
                            name="priority"
                            class="w-full px-4 py-3 text-gray-900 appearance-none bg-white bg-no-repeat bg-right pr-10"
                            style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-size: 1.5em;"
                            required>
                            <option value="low" @selected(old('priority')==='low')>
                                🟢 Low - Minor issue
                            </option>
                            <option value="medium" @selected(old('priority','medium')==='medium')>
                                🟡 Medium - Normal priority
                            </option>
                            <option value="high" @selected(old('priority')==='high')>
                                🔴 High - Urgent
                            </option>
                        </x-select-input>
                        <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                    </div>


                    <!-- Attachments -->
                    <div>
                        <x-input-label class="text-sm font-semibold text-gray-700 mb-2">
                            Attachments (optional)
                        </x-input-label>

                        {{-- Hidden input that we manage with JS --}}
                        <input
                            id="attachments_input"
                            name="attachments[]"
                            type="file"
                            class="hidden"
                            multiple
                        />

                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                id="add_attachment_btn"
                                class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium"
                            >
                                + Add file
                            </button>

                            <span class="text-xs text-gray-500">
                                Add up to 5 files (10MB each). JPEG/PNG/PDF.
                            </span>
                        </div>

                        <ul id="attachment_list" class="mt-3 space-y-2 text-sm"></ul>

                        <x-input-error :messages="$errors->get('attachments')" class="mt-2" />
                        <x-input-error :messages="collect($errors->get('attachments.*'))->flatten()->all()" class="mt-2" />

                    </div>


                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 gap-2">
                        <a href="{{ route('tickets.index') }}">
                           <x-secondary-button>
                                Cancel
                            </x-secondary-button>
                        </a>
                        <x-primary-button class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:ring-blue-500">
                            Create Ticket
                        </x-primary-button>
                    </div>
                </form>

            </div>

            <!-- Help Text -->
            <div class="mt-4 px-6">
                <p class="text-sm text-gray-500">
                    <span class="font-medium">Need help?</span> Contact our support team for assistance with urgent issues.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
(function () {
    const input = document.getElementById('attachments_input');
    const addBtn = document.getElementById('add_attachment_btn');
    const list = document.getElementById('attachment_list');

    const MAX_FILES = 5;
    const MAX_SIZE = 10 * 1024 * 1024; // 10MB
    const ALLOWED_TYPES = new Set([
        'image/jpeg',
        'image/png',
        'application/pdf',
    ]);

    // We'll keep an in-memory list and sync it back to the real input using DataTransfer.
    let files = [];

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        const kb = bytes / 1024;
        if (kb < 1024) return kb.toFixed(1) + ' KB';
        const mb = kb / 1024;
        return mb.toFixed(1) + ' MB';
    }

    function syncInput() {
        const dt = new DataTransfer();
        files.forEach(f => dt.items.add(f));
        input.files = dt.files;
    }

    function renderList() {
        list.innerHTML = '';

        if (files.length === 0) {
            const li = document.createElement('li');
            li.className = 'text-gray-500';
            li.textContent = 'No files added yet.';
            list.appendChild(li);
            return;
        }

        files.forEach((file, index) => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between bg-gray-50 border rounded-lg px-3 py-2';

            const left = document.createElement('div');
            left.className = 'flex flex-col';

            const name = document.createElement('span');
            name.className = 'font-medium text-gray-800';
            name.textContent = file.name;

            const meta = document.createElement('span');
            meta.className = 'text-xs text-gray-500';
            meta.textContent = `${file.type || 'unknown'} • ${formatBytes(file.size)}`;

            left.appendChild(name);
            left.appendChild(meta);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'text-red-600 hover:text-red-700 text-sm font-medium';
            removeBtn.textContent = 'Remove';
            removeBtn.addEventListener('click', () => {
                files.splice(index, 1);
                syncInput();
                renderList();
            });

            li.appendChild(left);
            li.appendChild(removeBtn);
            list.appendChild(li);
        });
    }

    function validateFile(file) {
        if (!ALLOWED_TYPES.has(file.type)) {
            alert(`"${file.name}" is not allowed. Only JPG, PNG, PDF.`);
            return false;
        }
        if (file.size > MAX_SIZE) {
            alert(`"${file.name}" is too large. Max 10MB.`);
            return false;
        }
        return true;
    }

    addBtn.addEventListener('click', () => {
        // Temporarily create a one-file picker so it feels like "add one at a time"
        const picker = document.createElement('input');
        picker.type = 'file';
        picker.accept = 'image/jpeg,image/png,application/pdf';

        picker.addEventListener('change', () => {
            if (!picker.files || picker.files.length === 0) return;

            const file = picker.files[0];

            if (files.length >= MAX_FILES) {
                alert(`You can only upload up to ${MAX_FILES} files.`);
                return;
            }

            if (!validateFile(file)) return;

            // Prevent duplicates by name+size (simple check)
            const dupe = files.some(f => f.name === file.name && f.size === file.size);
            if (dupe) {
                alert(`"${file.name}" is already added.`);
                return;
            }

            files.push(file);
            syncInput();
            renderList();
        });

        picker.click();
    });

    // Initial UI
    renderList();
})();
</script>
