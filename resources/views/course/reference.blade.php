@extends('layouts.app')

@section('content')
<div x-data="{ sidebarOpen: false }" class="flex max-w-7xl mx-auto relative pt-16">

  <!-- Sidebar Backdrop (mobile only) -->
  <div
    x-show="sidebarOpen"
    x-cloak
    @click="sidebarOpen = false"
    class="fixed inset-0 bg-black/30 z-40 md:hidden"
    aria-hidden="true">
  </div>

  <!-- SIDEBAR -->
  <aside
    class="fixed md:sticky top-16 left-0 z-50 md:z-0 w-64 h-[calc(100vh-4rem)] bg-white border-r border-gray-200 overflow-y-auto transform transition-transform duration-300 ease-in-out
           md:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    @keydown.escape.window="sidebarOpen = false"
    tabindex="-1"
    aria-label="Sidebar navigation">
    <nav class="p-6 space-y-6 text-sm">

      <!-- Getting Started -->
      <div x-data="{ open: true }">
        <button
          @click="open = !open"
          class="w-full flex justify-between items-center text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700 focus:outline-none">
          <span>Getting started</span>
          <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <ul x-show="open" x-collapse x-cloak class="mt-3 space-y-2">
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-indigo-50 hover:text-indigo-700 font-medium text-indigo-700">Quickstart</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Explore SDKs</a></li>
        </ul>
      </div>

      <!-- Guides -->
      <div x-data="{ open: false }">
        <button
          @click="open = !open"
          class="w-full flex justify-between items-center text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700 focus:outline-none">
          <span>Guides</span>
          <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <ul x-show="open" x-collapse x-cloak class="mt-3 space-y-2">
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Authentication</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Pagination</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Errors</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Webhooks</a></li>
        </ul>
      </div>

      <!-- Resources -->
      <div x-data="{ open: false }">
        <button
          @click="open = !open"
          class="w-full flex justify-between items-center text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700 focus:outline-none">
          <span>Resources</span>
          <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <ul x-show="open" x-collapse x-cloak class="mt-3 space-y-2">
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Contacts</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Conversations</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Messages</a></li>
          <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Groups</a></li>
        </ul>
      </div>

    </nav>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="flex-1 max-w-4xl mx-auto px-6 py-10 prose prose-indigo prose-lg min-h-screen">
    <h1>Welcome to Protocol API</h1>
    <p class="mb-6 text-lg text-gray-600">
      Use the Protocol API to access contacts, conversations, group messages, and more — seamlessly integrating your product into the workflows of devoted Protocol users.
    </p>

    <h2>Getting started</h2>
    <p>Create a new application in your developer settings, then read about how to make requests using our HTTP APIs or SDKs.</p>

    <h3>Quickstart</h3>
    <p>Follow these steps to begin integrating with the Protocol API.</p>

    <pre class="bg-gray-100 p-4 rounded-lg overflow-x-auto text-sm font-mono">
# Get your API key and install the SDK
    </pre>

    <h2>Guides</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Authentication</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Pagination</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Errors</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Webhooks</a></li>
    </ul>

    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
    <h2>Resources</h2>
    <ul class="list-disc pl-5 space-y-1">
      <li><a href="#" class="text-indigo-600 hover:underline">Contacts</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Conversations</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Messages</a></li>
      <li><a href="#" class="text-indigo-600 hover:underline">Groups</a></li>
    </ul>
  </main>
</div>
@endsection