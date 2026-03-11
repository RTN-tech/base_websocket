<script setup>
import { reactive, ref } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import resourceTimelinePlugin from '@fullcalendar/resource-timeline';
import interactionPlugin from '@fullcalendar/interaction';
import frLocale from "@fullcalendar/core/locales/fr";

const calendarRef = ref(null);
const currentYear = new Date().getFullYear();

const props = defineProps({
    resources: {
        type: Array,
        default: () => []
    },
    events: {
        type: Array,
        default: () => []
    }
})

const calendarOptions = reactive({
    schedulerLicenseKey: '0217608355-fcs-1697213741',
    plugins: [resourceTimelinePlugin, interactionPlugin],
    locale: frLocale,
    initialView: 'resourceTimelineYear', // Vue sur l'année
    headerToolbar: false,
    height: "auto",
    resourceAreaWidth: '150px',
    resourceAreaHeaderContent: 'PTBA',

    // 1️⃣ Fixer la période du 1er Janvier au 31 Décembre
    visibleRange: {
        start: `${currentYear}-01-01`,
        end: `${currentYear + 1}-01-01`
    },

    resources: props.resources,

    views: {
        resourceTimelineYear: {
            type: 'resourceTimeline',
            duration: { years: 1 },
            slotDuration: { days: 1 },
            slotLabelFormat: [
                {
                    month: 'long'
                },
                {
                    day: 'numeric'
                }
            ]
        }
    },

    selectable: true,
    editable: true,
    events: props.events,
});
</script>

<template>
    <div class="calendar-container">
        <FullCalendar
            :options="calendarOptions"
            ref="calendarRef"
        />
    </div>
</template>

<style scoped>
/* Pour que les jours ne soient pas trop larges et que l'année tienne à l'écran */
:deep(.fc-timeline-slot) {
    min-width: 30px !important;
}

:deep(.fc-timeline-slot-label-cushion) {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    text-transform: capitalize;
    font-size: 0.85rem;
}

/* Style pour la ligne des Mois (en haut) */
:deep(.fc-timeline-header .fc-timeline-slot-label:nth-child(1)) {
    background-color: #f0f2f5;
    font-weight: bold;
    color: #1a73e8;
    border-bottom: 1px solid #ddd;
}

/* Style pour la ligne des Jours (en bas) */
:deep(.fc-timeline-header .fc-timeline-slot-label:nth-child(2)) {
    background-color: #ffffff;
    font-size: 0.75rem;
    color: #666;
}

.calendar-container {
    padding: 10px;
}
</style>