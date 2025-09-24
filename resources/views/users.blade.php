@extends('layouts.app')

@section('content')
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-2xl font-semibold">Users</h2>
    <div class="flex gap-2">
      <button id="add-user-btn" class="px-3 py-2 bg-gradient-to-r from-green-800 to-green-500 hover:gradient-to-r
               hover:from-green-500 hover:to-green-800 focus:ring-2 focus:outline-none focus:ring-green-500 font-medium
                text-white rounded">Add</button>
      <button id="bulk-delete-btn" disabled class="px-3 py-2 bg-gradient-to-r from-red-800 to-red-500 hover:gradient-to-r
               hover:from-red-500 hover:to-red-800 focus:ring-2 focus:outline-none focus:ring-red-500 font-medium
                text-white rounded opacity-60">Bulk Delete</button>
    </div>
  </div>

  <div class="overflow-x-auto bg-gradient-to-r from-white to-amber-50 dark:from-gray-700 dark:to-gray-900 rounded shadow">
    <table id="users-table" class="min-w-full divide-y">
      <thead>
        <tr class="text-left text-xl">
          <th class="px-4 py-2"><input id="select-all" type="checkbox"></th>
          <th class="px-4 py-2">Name</th>
          <th class="px-4 py-2">Email</th>
          <th class="px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          <tr data-id="{{ $u['id'] }}" class="border-t">
            <td class="px-4 py-2"><input class="row-checkbox" type="checkbox"></td>
            <td class="px-4 py-2 name">{{ $u['name'] }}</td>
            <td class="px-4 py-2 email">{{ $u['email'] }}</td>
            <td class="px-4 py-2 ">
              <button class="edit-btn text-white bg-gradient-to-r from-yellow-600 to-yellow-300 hover:gradient-to-r
               hover:from-yellow-300 hover:to-yellow-600 focus:ring-2 focus:outline-none focus:ring-yellow-500 font-medium
                rounded-lg text-sm w-full sm:w-auto px-4 py-2 text-center">Edit</button>
              <button class="delete-btn text-white bg-gradient-to-r from-red-800 to-red-500 hover:gradient-to-r
               hover:from-red-500 hover:to-red-800 focus:ring-2 focus:outline-none focus:ring-red-500 font-medium
                rounded-lg text-sm w-full sm:w-auto px-4 py-2 text-center">Delete</button>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Modal (hidden by default) -->
  <div id="modal" class="fixed inset-0 bg-black/80 bg-opacity-50 hidden items-center justify-center ">
    <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md p-6">
      <h3 id="modal-title" class="text-lg font-semibold mb-4">Add User</h3>
      <form id="user-form" class="space-y-3">
        <input type="hidden" id="editing-id" value="">
        <div>
          <label class="block text-sm">Name</label>
          <input id="user-name" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div>
          <label class="block text-sm">Email</label>
          <input id="user-email" type="email" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="flex justify-end gap-2 md:p-4">
          <button type="button" id="modal-cancel" class="px-3 py-2 rounded border hover:bg-gray-100 dark:hover:bg-gray-900">Cancel</button>
          <button type="submit" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">Save</button>
        </div>
      </form>
    </div>
  </div>
@endsection
