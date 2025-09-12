<x-layout>
<x-navbar/>
<h2 class="text-2xl font-bold mb-4">Welcome, User</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="card bg-base-100 shadow">
    <div class="card-body">
      <h3 class="card-title">Orders</h3>
      <p>You have 3 active orders.</p>
    </div>
  </div>

  <div class="card bg-base-100 shadow">
    <div class="card-body">
      <h3 class="card-title">Saved Items</h3>
      <p>12 items saved for later.</p>
    </div>
  </div>

  <div class="card bg-base-100 shadow">
    <div class="card-body">
      <h3 class="card-title">Messages</h3>
      <p>2 unread messages.</p>
    </div>
  </div>
</div>
</x-layout>
