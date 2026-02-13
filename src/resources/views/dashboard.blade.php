<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6 p-6">
                <form method="POST" action="/tickets">
                    @csrf

                    <div>
                        <label>Subject</label><br>
                        <input type="text" name="subject" value="Test Ticket" />
                    </div>

                    <div class="mt-4">
                        <label>Description</label><br>
                        <textarea name="description">This is a test ticket</textarea>
                    </div>

                    <div class="mt-4">
                        <label>Priority</label><br>
                        <select name="priority">
                            <option value="low">low</option>
                            <option value="medium" selected>medium</option>
                            <option value="high">high</option>
                        </select>
                    </div>

                    <button type="submit" class="mt-4 bg-blue-500 px-4 py-2 rounded">
                        Create Ticket
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
