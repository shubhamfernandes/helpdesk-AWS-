<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin — Tickets
            </h2>
            <div class="text-sm text-gray-600">
                <span class="font-medium">{{ $tickets->total() }}</span> total tickets
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            ticket: null,
            saving: false,
            error: null,

            open(t) {
                this.ticket = t;
                this.error = null;
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'ticket-workflow' }));
            },

            close() {
                window.dispatchEvent(new CustomEvent('close-modal', { detail: 'ticket-workflow' }));
                this.ticket = null;
                this.error = null;
                this.saving = false;
            },

            async save() {
            this.saving = true;
            this.error = null;

            const form = this.$refs.workflowForm;
            const formData = new FormData(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST', // still POST because _method=PATCH
                    headers: { 'Accept': 'application/json' },
                    body: formData,
                });

                const data = await res.json();

                if (!res.ok || data.ok === false) {
                    this.error = data.message ?? 'Something went wrong';
                    return;
                }

                // ✅ Laravel Resource sometimes wraps in { data: {...} }
                const updated = data.ticket?.data ?? data.ticket;

                // Update modal state
                this.ticket.status = updated.status;
                this.ticket.priority = updated.priority;

                // ✅ Tell the table row to update without refresh
                window.dispatchEvent(new CustomEvent('ticket-updated', { detail: updated }));

                this.close();
            } catch (e) {
                this.error = 'Network error. Try again.';
            } finally {
                this.saving = false;
            }
        }
        }"
        x-on:open-ticket.window="open($event.detail)"
        class="py-6"
    >
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-admin.tickets-table :tickets="$tickets" />
        </div>

        <x-admin.ticket-workflow-modal />
    </div>
</x-app-layout>
