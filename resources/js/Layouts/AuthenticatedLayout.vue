<script setup lang="ts">
import { ref } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import NavLink from '@/Components/NavLink.vue'
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const showingNavigationDropdown = ref(false)
const showNotifications = ref(false)
</script>

<template>
    <div class="min-h-screen bg-slate-50">

        <!-- NAVBAR -->
        <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur">

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="flex h-16 items-center justify-between">

                    <!-- LEFT -->
                    <div class="flex items-center gap-10">

                        <!-- Logo -->
                        <Link :href="route('dashboard')" class="flex items-center gap-2">
                            <ApplicationLogo class="h-9 w-auto text-slate-800" />
                        </Link>

                        <!-- Nav Links -->
                        <div class="hidden sm:flex gap-6">
                            <NavLink
                                :href="route('dashboard')"
                                :active="route().current('dashboard')"
                            >
                                Dashboard
                            </NavLink>
                        </div>

                    </div>

                    <!-- RIGHT ACTIONS -->
                    <div class="flex items-center gap-3">

                        <!-- Notifications -->
                        <div class="relative">

                            <button
                                @click="showNotifications = !showNotifications"
                                class="relative rounded-xl p-2 hover:bg-slate-100 transition"
                            >
                                🔔

                                <span
                                    v-if="page.props.notifications?.length"
                                    class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs text-white"
                                >
                                    {{ page.props.notifications.length }}
                                </span>
                            </button>

                            <!-- Dropdown -->
                            <div
                                v-if="showNotifications && page.props.notifications?.length"
                                class="absolute right-0 mt-3 w-80 rounded-2xl border border-slate-200 bg-white shadow-xl overflow-hidden"
                            >

                                <div class="px-4 py-3 border-b bg-slate-50">
                                    <p class="text-sm font-semibold text-slate-700">
                                        Notifications
                                    </p>
                                </div>

                                <div class="max-h-80 overflow-y-auto">

                                    <div
                                        v-for="notification in page.props.notifications"
                                        :key="notification.id"
                                        class="px-4 py-3 border-b last:border-none hover:bg-slate-50 transition"
                                    >
                                        <p class="font-medium text-slate-800 text-sm">
                                            {{ notification.data.message }}
                                        </p>

                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ notification.data.title }}
                                        </p>
                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- User -->
                        <Dropdown align="right" width="48">

                            <template #trigger>
                                <button class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                                    {{ $page.props.auth.user.name }}
                                </button>
                            </template>

                            <template #content>
                                <DropdownLink :href="route('profile.edit')">
                                    Profile
                                </DropdownLink>

                                <DropdownLink
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                >
                                    Log Out
                                </DropdownLink>
                            </template>

                        </Dropdown>

                        <!-- Mobile -->
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="sm:hidden rounded-xl p-2 hover:bg-slate-100"
                        >
                            ☰
                        </button>

                    </div>

                </div>
            </div>

            <!-- MOBILE -->
            <div
                v-if="showingNavigationDropdown"
                class="sm:hidden border-t border-slate-200 bg-white"
            >
                <div class="px-4 py-3 space-y-2">

                    <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">
                        Dashboard
                    </ResponsiveNavLink>

                    <div class="border-t pt-3 mt-3">
                        <div class="text-sm font-medium text-slate-800">
                            {{ $page.props.auth.user.name }}
                        </div>

                        <div class="text-xs text-slate-500">
                            {{ $page.props.auth.user.email }}
                        </div>
                    </div>

                </div>
            </div>

        </nav>

        <!-- PAGE -->
        <header v-if="$slots.header" class="bg-white border-b">
            <div class="mx-auto max-w-7xl px-4 py-6">
                <slot name="header" />
            </div>
        </header>

        <main>
            <slot />
        </main>

    </div>
</template>