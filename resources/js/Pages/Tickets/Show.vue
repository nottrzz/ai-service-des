<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    ticket: Object,
    users: Array
})

const replyForm = useForm({
    message: ''
})

const statusForm = useForm({
    status: props.ticket.status
})

const assignForm = useForm({
    assigned_to: props.ticket.assigned_to ?? ''
})

const submitReply = () => {
    replyForm.post(`/tickets/${props.ticket.id}/reply`, {
        preserveScroll: true,
        onSuccess: () => replyForm.reset()
    })
}

const updateStatus = () => {
    statusForm.patch(`/tickets/${props.ticket.id}/status`)
}

const assignTicket = () => {
    assignForm.patch(`/tickets/${props.ticket.id}/assign`)
}
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 p-8">

        <div class="mx-auto max-w-5xl space-y-6">

            <!-- Back -->
            <a
                href="/tickets"
                class="inline-flex items-center text-sm text-slate-600 hover:text-slate-900 transition"
            >
                ← Back to Tickets
            </a>

            <!-- Ticket Card -->
            <div class="rounded-3xl bg-white shadow-sm border border-slate-200 p-8 space-y-6">

                <!-- Header -->
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">
                        {{ ticket.title }}
                    </h1>

                    <p class="mt-3 text-slate-500 leading-relaxed">
                        {{ ticket.description }}
                    </p>

                    <!-- Attachment -->
                    <div v-if="ticket.attachment_path" class="mt-5">
                        <a
                            :href="`/storage/${ticket.attachment_path}`"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition"
                        >
                            📎 Attachment
                        </a>
                    </div>
                </div>

                <!-- Controls Grid -->
                <div class="grid gap-6 md:grid-cols-2">

                    <!-- Status -->
                    <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200">
                        <h2 class="text-sm font-semibold text-slate-700 mb-3">
                            Status
                        </h2>

                        <div class="flex gap-3">
                            <select
                                v-model="statusForm.status"
                                class="flex-1 rounded-xl border border-slate-300 px-4 py-3 bg-white"
                            >
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>

                            <button
                                @click="updateStatus"
                                class="rounded-xl bg-slate-900 px-5 py-3 text-white font-medium hover:bg-slate-800 transition"
                            >
                                Update
                            </button>
                        </div>
                    </div>

                    <!-- Assign -->
                    <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200">
                        <h2 class="text-sm font-semibold text-slate-700 mb-3">
                            Assign Staff
                        </h2>

                        <div class="flex gap-3">
                            <select
                                v-model="assignForm.assigned_to"
                                class="flex-1 rounded-xl border border-slate-300 px-4 py-3 bg-white"
                            >
                                <option value="">Unassigned</option>
                                <option
                                    v-for="user in users"
                                    :key="user.id"
                                    :value="user.id"
                                >
                                    {{ user.name }}
                                </option>
                            </select>

                            <button
                                @click="assignTicket"
                                class="rounded-xl bg-blue-600 px-5 py-3 text-white font-medium hover:bg-blue-700 transition"
                            >
                                Assign
                            </button>
                        </div>

                        <p
                            v-if="ticket.assignee"
                            class="mt-3 text-sm text-slate-500"
                        >
                            Assigned to:
                            <span class="font-medium text-slate-800">
                                {{ ticket.assignee.name }}
                            </span>
                        </p>
                    </div>

                </div>

                <!-- Conversation -->
                <div class="border-t pt-6 space-y-4">

                    <h2 class="text-xl font-semibold text-slate-900">
                        Conversation
                    </h2>

                    <div class="space-y-3 max-h-[320px] overflow-y-auto pr-2">
                        <div
                            v-for="message in ticket.messages"
                            :key="message.id"
                            class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-slate-700"
                        >
                            {{ message.message }}
                        </div>
                    </div>

                    <!-- Reply -->
                    <form @submit.prevent="submitReply" class="space-y-3">
                        <textarea
                            v-model="replyForm.message"
                            rows="4"
                            placeholder="Write a reply..."
                            class="w-full rounded-2xl border border-slate-300 p-4 focus:ring-2 focus:ring-slate-400 outline-none bg-white"
                        />

                        <button
                            type="submit"
                            class="rounded-xl bg-blue-600 px-6 py-3 text-white font-medium hover:bg-blue-700 transition"
                        >
                            Send Reply
                        </button>
                    </form>

                </div>

            </div>

        </div>
    </div>
</template>