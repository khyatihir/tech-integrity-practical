<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div> --}}

            <div class="grid gap-6 md:grid-cols-2">
                @can('task.view')
                <a href="{{ route('tasks.index') }}" class="block rounded-2xl border border-gray-200 bg-white px-6 py-8 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-gray-700 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600 dark:text-indigo-400">Tasks</p>
                            <h3 class="mt-4 text-2xl font-semibold text-gray-900 dark:text-white">View All Tasks</h3>
                            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">Browse your task list, update status, and manage subtasks.</p>
                        </div>
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m-6-8h6m5 4v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6" />
                            </svg>
                        </div>
                    </div>
                </a>
                @endcan

                @can('task.create')
                <a href="{{ route('tasks.create') }}" class="block rounded-2xl border border-gray-200 bg-white px-6 py-8 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-gray-700 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600 dark:text-emerald-400">Create</p>
                            <h3 class="mt-4 text-2xl font-semibold text-gray-900 dark:text-white">Add New Task</h3>
                            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">Create a new task quickly and keep your project moving forward.</p>
                        </div>
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                    </div>
                </a>
                @endcan

                @can('user.manage')
                    <a href="{{ route('users.index') }}" class="block rounded-2xl border border-gray-200 bg-white px-6 py-8 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-gray-700 dark:bg-gray-900">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-wide text-rose-600 dark:text-rose-400">Users</p>
                                <h3 class="mt-4 text-2xl font-semibold text-gray-900 dark:text-white">Manage Users</h3>
                                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">View and manage user accounts, roles, and permissions.</p>
                            </div>
                            <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 11-8 0 4 4 0 018 0zm4 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                    </a>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
