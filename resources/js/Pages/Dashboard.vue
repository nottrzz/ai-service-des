<script setup lang="ts">
defineProps({
    stats: Object
})
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-slate-100 to-slate-200 p-8">
        <div class="mx-auto max-w-7xl">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                    AI Employee Service Desk
                </h1>

                <p class="mt-2 text-slate-500 text-lg">
                    Welcome back 👋 Here’s what’s happening in your system today.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                <!-- Total -->
                <div class="group rounded-2xl bg-white/80 backdrop-blur border border-slate-200 p-6 shadow-sm hover:shadow-lg transition-all duration-300">
                    <p class="text-sm font-medium text-slate-500">Total Tickets</p>
                    <h2 class="mt-3 text-4xl font-bold text-slate-900 tracking-tight">
                        {{ stats.total }}
                    </h2>
                    <div class="mt-4 h-1 w-16 rounded-full bg-slate-300 group-hover:bg-slate-400 transition"></div>
                </div>

                <!-- Open -->
                <div class="group rounded-2xl bg-white/80 backdrop-blur border border-slate-200 p-6 shadow-sm hover:shadow-lg transition-all duration-300">
                    <p class="text-sm font-medium text-slate-500">Open Tickets</p>
                    <h2 class="mt-3 text-4xl font-bold text-blue-600">
                        {{ stats.open }}
                    </h2>
                    <div class="mt-4 h-1 w-16 rounded-full bg-blue-200 group-hover:bg-blue-300 transition"></div>
                </div>

                <!-- Resolved -->
                <div class="group rounded-2xl bg-white/80 backdrop-blur border border-slate-200 p-6 shadow-sm hover:shadow-lg transition-all duration-300">
                    <p class="text-sm font-medium text-slate-500">Resolved</p>
                    <h2 class="mt-3 text-4xl font-bold text-emerald-600">
                        {{ stats.resolved }}
                    </h2>
                    <div class="mt-4 h-1 w-16 rounded-full bg-emerald-200 group-hover:bg-emerald-300 transition"></div>
                </div>

                <!-- Unassigned -->
                <div class="group rounded-2xl bg-white/80 backdrop-blur border border-slate-200 p-6 shadow-sm hover:shadow-lg transition-all duration-300">
                    <p class="text-sm font-medium text-slate-500">Unassigned</p>
                    <h2 class="mt-3 text-4xl font-bold text-amber-500">
                        {{ stats.unassigned }}
                    </h2>
                    <div class="mt-4 h-1 w-16 rounded-full bg-amber-200 group-hover:bg-amber-300 transition"></div>
                </div>

            </div>

        </div>
    </div>
</template>