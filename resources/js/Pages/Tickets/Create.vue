<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

const form = useForm({
    title: '',
    category: '',
    priority: 'medium',
    description: '',
    attachment: null
})

const submit = () => {
    form.post('/tickets')
}
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-10 px-6">

        <div class="mx-auto max-w-3xl">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                    Create Support Ticket
                </h1>

                <p class="mt-2 text-slate-500 text-lg">
                    Submit a request to HR, IT, Finance, or General Support. We’ll route it automatically.
                </p>
            </div>

            <!-- Form Card -->
            <div class="rounded-3xl bg-white shadow-sm border border-slate-200 p-8">

                <form @submit.prevent="submit" class="space-y-8">

                    <!-- Title -->
                    <div>
                        <label class="text-sm font-semibold text-slate-700">
                            Ticket Title
                        </label>

                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="e.g. Laptop can't connect to WiFi"
                            class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 bg-white
                                   focus:outline-none focus:ring-2 focus:ring-slate-400 transition"
                        />
                    </div>

                    <!-- Grid Section -->
                    <div class="grid gap-6 md:grid-cols-2">

                        <!-- Category -->
                        <div>
                            <label class="text-sm font-semibold text-slate-700">
                                Category
                            </label>

                            <select
                                v-model="form.category"
                                class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 bg-white
                                       focus:outline-none focus:ring-2 focus:ring-slate-400 transition"
                            >
                                <option value="">Select category</option>
                                <option>IT Support</option>
                                <option>HR Request</option>
                                <option>Finance</option>
                                <option>General Support</option>
                            </select>
                        </div>

                        <!-- Priority -->
                        <div>
                            <label class="text-sm font-semibold text-slate-700">
                                Priority
                            </label>

                            <select
                                v-model="form.priority"
                                class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 bg-white
                                       focus:outline-none focus:ring-2 focus:ring-slate-400 transition"
                            >
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>

                    </div>

                    <!-- Attachment -->
                    <div>
                        <label class="text-sm font-semibold text-slate-700">
                            Attachment
                        </label>

                        <div class="mt-2 flex items-center justify-between rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-4">
                            <input
                                type="file"
                                @input="form.attachment = $event.target.files[0]"
                                class="text-sm text-slate-600"
                            />
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="text-sm font-semibold text-slate-700">
                            Description
                        </label>

                        <textarea
                            v-model="form.description"
                            rows="6"
                            placeholder="Describe your issue in detail..."
                            class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 bg-white
                                   focus:outline-none focus:ring-2 focus:ring-slate-400 transition"
                        />
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end pt-4 border-t border-slate-200">
                        <button
                            type="submit"
                            class="rounded-2xl bg-blue-600 px-6 py-3 font-semibold text-white
                                   hover:bg-blue-700 transition shadow-sm"
                        >
                            Submit Ticket
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>
</template>