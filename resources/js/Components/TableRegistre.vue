<template>
    <div class="mt-4">

        <table class="min-w-full border text-sm">
            <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">N° Bon</th>
                <th class="p-2 border">Producteur</th>
                <th class="p-2 border">Date</th>
                <th class="p-2 border">Caissettes</th>
            </tr>
            </thead>

            <tbody>
            <tr v-for="item in data" :key="item.id" class="border">
                <td class="p-2 border">{{ item.numero_bon_pesee }}</td>

                <td class="p-2 border">
                    {{ item.arrivee_producteur?.producteur?.nom_producteur }}
                </td>

                <td class="p-2 border">
                    {{ item.date_reception }}
                </td>

                <td class="p-2 border">
                        <span v-for="c in item.nombre_caissette" :key="c.id">
                            {{ c.designation }} ({{ c.nbre_caissette }})
                        </span>
                </td>
            </tr>
            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="mt-2 flex gap-1">
            <button v-for="link in links" :key="link.url"
                    v-html="link.label"
                    class="px-2 py-1 border rounded"
                    :class="{ 'bg-blue-500 text-white': link.active }"
                    :disabled="!link.url"
                    @click="go(link.url)"
            />
        </div>

    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';

const props = defineProps({
    data: Array,
    links: Array,
});

const go = (url) => {
    router.visit(url, { preserveState: true });
};
</script>
