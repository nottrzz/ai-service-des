<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

defineProps({
    tickets: Array
})

const getStatusClass = (status: string) => {
    switch (status) {
        case 'open':
            return 'bg-blue-50 text-blue-700 border-blue-200'
        case 'in_progress':
            return 'bg-amber-50 text-amber-700 border-amber-200'
        case 'resolved':
            return 'bg-emerald-50 text-emerald-700 border-emerald-200'
        case 'closed':
            return 'bg-slate-100 text-slate-600 border-slate-200'
        default:
            return 'bg-slate-100 text-slate-600 border-slate-200'
    }
}

const getPriorityClass = (priority: string) => {
    switch (priority) {
        case 'high':
            return 'text-red-600'
        case 'medium':
            return 'text-amber-600'
        case 'low':
            return 'text-emerald-600'
        default:
            return 'text-slate-600'
    }
}
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 p-8">

        <div class="mx-auto max-w-6xl">

            <!-- Header -->
            <div class="mb-8 flex items-end justify-between">

                <div>
                    <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                        Tickets
                    </h1>

                    <p class="mt-2 text-slate-500 text-lg">
                        Manage employee support requests with clarity & speed.
                    </p>
                </div>

                <Link
                    href="/tickets/create"
                    class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition"
                >
                    + Create Ticket
                </Link>
            </div>

            <!-- Table Card -->
            <div class="rounded-3xl bg-white shadow-sm border border-slate-200 overflow-hidden">

                <!-- Header Row -->
                <div class="grid grid-cols-4 bg-slate-50 px-6 py-4 text-sm font-semibold text-slate-600">
                    <div>Ticket</div>
                    <div>Category</div>
                    <div>Priority</div>
                    <div>Status</div>
                </div>

                <!-- Rows -->
                <div>
                    <div
                        v-for="ticket in tickets"
                        :key="ticket.id"
                        @click="$inertia.visit(`/tickets/${ticket.id}`)"
                        class="grid grid-cols-4 px-6 py-5 border-t cursor-pointer hover:bg-slate-50 transition group"
                    >

                        <!-- Title -->
                        <div class="font-medium text-slate-800 group-hover:text-slate-900">
                            {{ ticket.title }}
                        </div>

                        <!-- Category -->
                        <div class="text-slate-600">
                            {{ ticket.category }}
                        </div>

                        <!-- Priority -->
                        <div>
                            <span :class="getPriorityClass(ticket.priority)" class="font-medium capitalize">
                                {{ ticket.priority }}
                            </span>
                        </div>

                        <!-- Status -->
                        <div>
                            <span
                                class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium"
                                :class="getStatusClass(ticket.status)"
                            >
                                {{ ticket.status.replace('_', ' ') }}
                            </span>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</template>