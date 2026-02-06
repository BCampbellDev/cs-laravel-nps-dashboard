<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { computed, reactive } from "vue";
import { router, usePage } from "@inertiajs/vue3";

const page = usePage();

const alerts = computed(() => page.props.alerts);
const parkCodes = computed(() => page.props.parkCodes || []);
const wpStatuses = computed(() => page.props.wpStatuses || []);

const form = reactive({
    q: page.props.filters?.q || "",
    park: page.props.filters?.park || "",
    status: page.props.filters?.status || "",
    public: page.props.filters?.public || "",
    sort: page.props.filters?.sort || "last_indexed_at",
    dir: page.props.filters?.dir || "desc",
});

function applyFilters() {
    router.get(route("dashboard.nps-alerts"), form, {
        preserveState: true,
        replace: true,
    });
}

function resetFilters() {
    form.q = "";
    form.park = "";
    form.status = "";
    form.public = "";
    form.sort = "last_indexed_at";
    form.dir = "desc";
    applyFilters();
}
</script>

<template>
    <AppLayout title="Dashboard">
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-semibold">NPS Alerts</h1>
                <div class="text-sm text-gray-500">
                    Showing {{ alerts.total }} total
                </div>
            </div>

            <!-- Filters -->
            <div
                class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-6 gap-3"
            >
                <input
                    v-model="form.q"
                    class="border rounded px-3 py-2 md:col-span-2"
                    placeholder="Search title/description..."
                    @keyup.enter="applyFilters"
                />

                <select v-model="form.park" class="border rounded px-3 py-2">
                    <option value="">All parks</option>
                    <option v-for="p in parkCodes" :key="p" :value="p">
                        {{ p }}
                    </option>
                </select>

                <select v-model="form.status" class="border rounded px-3 py-2">
                    <option value="">All WP statuses</option>
                    <option v-for="s in wpStatuses" :key="s" :value="s">
                        {{ s }}
                    </option>
                </select>

                <select v-model="form.public" class="border rounded px-3 py-2">
                    <option value="">Public? (any)</option>
                    <option value="1">Public (publish)</option>
                    <option value="0">Not public</option>
                </select>

                <div class="flex gap-2">
                    <button
                        class="px-3 py-2 rounded bg-black text-white"
                        @click="applyFilters"
                    >
                        Apply
                    </button>
                    <button
                        class="px-3 py-2 rounded border"
                        @click="resetFilters"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="text-left p-3">Title</th>
                            <th class="text-left p-3">Park</th>
                            <th class="text-left p-3">Category</th>
                            <th class="text-left p-3">Last Indexed</th>
                            <th class="text-left p-3">WP Status</th>
                            <th class="text-left p-3">WP Post</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="a in alerts.data"
                            :key="a.id"
                            class="border-t"
                        >
                            <td class="p-3">
                                <div class="font-medium">{{ a.title }}</div>
                                <div class="text-gray-500 text-xs break-all">
                                    {{ a.nps_id }}
                                </div>
                            </td>
                            <td class="p-3">{{ a.park_code }}</td>
                            <td class="p-3">{{ a.category || "—" }}</td>
                            <td class="p-3">
                                {{ a.last_indexed_at || "—" }}
                            </td>
                            <td class="p-3">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded text-xs"
                                    :class="
                                        a.wp_status === 'publish'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-gray-100 text-gray-800'
                                    "
                                >
                                    {{ a.wp_status || "—" }}
                                </span>
                            </td>
                            <td class="p-3">
                                <span v-if="a.wp_post_id"
                                    >#{{ a.wp_post_id }}</span
                                >
                                <span v-else class="text-gray-500">—</span>
                            </td>
                        </tr>

                        <tr v-if="alerts.data.length === 0">
                            <td
                                colspan="6"
                                class="p-6 text-center text-gray-500"
                            >
                                No alerts match your filters.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex gap-2 flex-wrap">
                <button
                    v-for="link in alerts.links"
                    :key="link.label"
                    class="px-3 py-2 rounded border text-sm"
                    :class="link.active ? 'bg-black text-white' : ''"
                    :disabled="!link.url"
                    v-html="link.label"
                    @click="
                        link.url &&
                        router.get(
                            link.url,
                            {},
                            { preserveState: true, replace: true },
                        )
                    "
                />
            </div>
        </div>
    </AppLayout>
</template>
