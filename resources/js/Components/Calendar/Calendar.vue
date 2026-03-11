<template>
    <div class="calendar-wrapper relative">
        <FullCalendar ref="fullCalendar" :options="calendarOptions" />

        <ContextMenuCalendar
            :visible="contextMenu.visible"
            :x="contextMenu.x"
            :y="contextMenu.y"
            :event-data="contextMenu.event"
            @close="contextMenu.visible = false"
            @action="(data) => $emit('context-menu-action', data)"
        />
    </div>
</template>

<script setup>
import {ref, watch, reactive} from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import listPlugin from '@fullcalendar/list'
import interactionPlugin from '@fullcalendar/interaction'
import frLocale from '@fullcalendar/core/locales/fr'
import ContextMenuCalendar from "@/Components/Calendar/ContextMenuCalendar.vue";

const emit = defineEmits(['change-period', 'context-menu-action', 'event-update'])
const props = defineProps({
    events: {type: Array, default: () => []}
})

const contextMenu = reactive({visible: false, x: 0, y: 0, event: null});

const calendarOptions = ref({
    plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
    initialView: 'dayGridMonth',
    locale: frLocale,
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },

    // --- LOGIQUE DE RESTRICTION ---
    editable: true, // Doit rester à true pour activer les plugins d'interaction

    // Empêche le drag & drop si ce n'est pas un agenda
    eventStartEditable: false,
    // Empêche le redimensionnement si ce n'est pas un agenda
    eventDurationEditable: false,

    // Hook spécifique pour activer/désactiver les interactions par événement
    eventDidMount: (info) => {
        const isAgenda = info.event.extendedProps.is_agenda;

        // Configuration du clic droit (ContextMenu)
        if (isAgenda) {
            info.el.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                contextMenu.x = e.clientX;
                contextMenu.y = e.clientY;
                contextMenu.event = info.event;
                contextMenu.visible = true;
            });
        }
    },

    // Cette fonction contrôle si un événement PEUT être déplacé ou redimensionné dynamiquement
    eventContent: (arg) => {
        // Optionnel : on peut ajouter une classe CSS ou un indicateur visuel ici
        return {html: `<div>${arg.event.title}</div>`};
    },

    // --- MÉTHODES DE MISE À JOUR (DROP & RESIZE) ---

    // Déclenché après le déplacement (Drag & Drop)
    eventDrop: (info) => {
        handleEventUpdate(info);
    },

    // Déclenché après le redimensionnement (Tirer la taille)
    eventResize: (info) => {
        handleEventUpdate(info);
    },

    // Sécurité supplémentaire : empêche physiquement le drop si non agenda
    eventAllow: (dropInfo, draggedEvent) => {
        return draggedEvent.extendedProps.is_agenda === true;
    },

    datesSet(info) {
        emit('change-period', {
            year: info.view.currentStart.getFullYear(),
            start: info.startStr,
            end: info.endStr
        })
    },
    selectable: true,
    dayMaxEvents: true,
    events: props.events
})

/**
 * Gère l'envoi des nouvelles dates au composant parent
 */
const handleEventUpdate = (info) => {
    // Si par erreur FullCalendar permet l'action sur un non-agenda, on annule
    if (!info.event.extendedProps.is_agenda) {
        info.revert();
        return;
    }

    emit('event-update', {
        id: info.event.id,
        start: info.event.startStr,
        end: info.event.endStr,
        event: info.event
    });
}

// Watcher pour mettre à jour les événements et injecter la propriété editable dynamiquement
watch(() => props.events, (newEvents) => {
    calendarOptions.value.events = newEvents.map(event => ({
        ...event,
        // On injecte la permission directement dans l'objet événement
        // pour que FullCalendar sache s'il peut le manipuler
        startEditable: event.is_agenda === true,
        durationEditable: event.is_agenda === true
    }));
}, {deep: true, immediate: true});
</script>

<style scoped>
.calendar-wrapper {
    padding: 20px;
    background: white;
}

:deep(.fc-toolbar-title) {
    font-size: 1.5rem !important;
    color: #333;
}

:deep(.fc-button) {
    background-color: #2c3e50 !important;
    border: none !important;
}

/* Style pour montrer quels événements sont déplaçables */
:deep(.fc-event-draggable) {
    cursor: grab !important;
}

:deep(.fc-event-draggable:active) {
    cursor: grabbing !important;
}

:deep(.fc-event) {
    padding: 2px 4px;
}
</style>