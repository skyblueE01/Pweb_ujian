<x-app-layout>
<div x-data="{
        openCreate: false,
        openEditModal: false,
        editData: {},

        async openEdit(id) {
            const res = await fetch(`/contacts/${id}`, {
                headers: { 'Accept': 'application/json' }
            });
            this.editData = await res.json();
            this.openEditModal = true;
        }
    }"
    class="max-w-6xl mx-auto p-6">

    <div class="bg-white shadow rounded p-6">

        <h2 class="text-3xl font-bold mb-4">Contacts</h2>

        <!-- Search -->
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Search name/email..."
                   class="border px-3 py-2 rounded w-64">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Search
            </button>
        </form>

        <button @click="openCreate = true"
            class="px-4 py-2 bg-green-600 text-white rounded mb-4">
            + New Contact
        </button>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse">
            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Phone</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $c)
                <tr class="border-b">
                    <td class="p-3">{{ $c->id }}</td>
                    <td class="p-3">{{ $c->name }}</td>
                    <td class="p-3">{{ $c->email }}</td>
                    <td class="p-3">{{ $c->phone }}</td>
                    <td class="p-3">
                        <button @click="openEdit({{ $c->id }})"
                            class="px-3 py-1 bg-blue-600 text-white rounded">
                            Edit
                        </button>

                        <form action="{{ route('contacts.destroy', $c) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded"
                                onclick="return confirm('Delete?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $contacts->links() }}</div>
    </div>

    @include('contacts.modal')

</div>
</x-app-layout>
