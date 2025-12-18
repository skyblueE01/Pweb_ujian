<!-- CREATE MODAL -->
<div x-show="openCreate" x-cloak
     class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow w-96">
        <h2 class="text-xl font-bold mb-3">New Contact</h2>

        <form action="{{ route('contacts.store') }}" method="POST">
            @csrf

            <input name="name" placeholder="Name"
                class="border w-full px-3 py-2 mb-2 rounded" required>

            <input name="email" placeholder="Email"
                class="border w-full px-3 py-2 mb-2 rounded" required>

            <input name="phone" placeholder="Phone"
                class="border w-full px-3 py-2 mb-3 rounded">

            <div class="flex justify-end gap-2">
                <button @click="openCreate = false" type="button"
                    class="px-3 py-2 bg-gray-500 text-white rounded">Cancel</button>

                <button class="px-3 py-2 bg-green-600 text-white rounded">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div x-show="openEditModal" x-cloak
     class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow w-96">
        <h2 class="text-xl font-bold mb-3">Edit Contact</h2>

        <form :action="'/contacts/' + editData.id" method="POST">
            @csrf
            @method('PUT')

            <input name="name" x-model="editData.name"
                class="border w-full px-3 py-2 mb-2 rounded" required>

            <input name="email" x-model="editData.email"
                class="border w-full px-3 py-2 mb-2 rounded" required>

            <input name="phone" x-model="editData.phone"
                class="border w-full px-3 py-2 mb-3 rounded">

            <div class="flex justify-end gap-2">
                <button @click="openEditModal = false" type="button"
                    class="px-3 py-2 bg-gray-500 text-white rounded">Cancel</button>

                <button class="px-3 py-2 bg-blue-600 text-white rounded">Update</button>
            </div>
        </form>
    </div>
</div>
