import {Modal} from 'ant-design-vue';
import {h} from 'vue';

export const confirm_save = (callback = () => {}, title = null, content = null, okText = null) => {
    Modal.confirm({
        title: title ?? 'Confirmation',
        content: h('div', {}, [
            // h('h4', {class: 'font-medium'}, [title]),
            h('p', {class: 'text-xs'}, [content ?? 'Voulez vous vraiment continuer l\'enregistrement ?'])
        ]),
        okText: okText ?? 'CONTINNUER',
        cancelText: 'ANNULER',
        okType: 'primary',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            callback();
        },
        onCancel() {

        },
    });
}

export const confirm_delete = (callback = () => {}, title = null, content = null, okText = null) => {
    Modal.confirm({
        title: title ?? 'Confirmation',
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [content ?? 'Voulez vous vraiment continuer la suppression ?'])
        ]),
        okText: okText ?? 'SUPPRIMER',
        cancelText: 'ANNULER',
        okType: 'primary',
        okButtonProps: {class: '!bg-red-500'},
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            callback();
        },
        onCancel() {

        },
    });
}

export const confirm_print = (callback = () => {}, title = null, content = null, okText = null) => {
    Modal.confirm({
        title: title ?? 'Confirmation',
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [content ?? 'Voulez vous vraiment continuer l\'impression ?'])
        ]),
        okText: okText ?? 'OUI',
        cancelText: 'NON',
        okType: 'primary',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            callback();
        },
        onCancel() {

        },
    });
}

export const confirm_reinitialize = (callback = () => {}, title = null, content = null, okText = null) => {
    Modal.confirm({
        title: title ?? 'Confirmation',
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [content ?? 'Voulez vous vraiment réinitialisé les données ?'])
        ]),
        okText: okText ?? 'OUI',
        cancelText: 'NON',
        okType: 'primary',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            callback();
        },
        onCancel() {

        },
    });
}

export const confirm_validation = (callback = () => {}, title = null, content = null, okText = null, callcancel = () => {}) => {
    Modal.confirm({
        title: title ?? 'Confirmation',
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [content ?? 'Voulez-vous vraiment continuer la validation ?'])
        ]),
        okText: okText ?? 'OUI',
        cancelText: 'NON',
        okType: 'primary',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            callback();
        },
        onCancel() {
            // Si `callcancel` est null ou undefined, il sera remplacé par une fonction vide
            (callcancel ?? (() => {}))();
        },
    });
}

export const confirm_import = (callback = () => {}, fileCount = 1, folderName = null, description = null) => {
    const title = fileCount === 1 
        ? `Importer 1 fichier sur ce site ?`
        : `Importer ${fileCount} fichiers sur ce site ?`;
    
    const defaultDescription = folderName
        ? `Tous les fichiers seront téléchargés depuis "${folderName}".\nVérifiez l'intégrité et la confiance.\n`
        : 'Tous les fichiers seront téléchargés. Vérifiez l\'intégrité et la confiance.\n';
    
    Modal.confirm({
        title: title,
        content: h('div', {}, [
            h('p', {class: 'text-xs text-gray-600'}, [description ?? defaultDescription])
        ]),
        okText: 'Importer',
        cancelText: 'Annuler',
        okType: 'primary',
        okButtonProps: {class: '!bg-cyan-500'},
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            callback();
        },
        onCancel() {},
    });
}

export const alert_error = (message = 'Une erreur est survenue', title = 'Erreur') => {
    Modal.error({
        title: title,
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [message])
        ]),
        okText: 'OK',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {},
    });
}

export const alert_success = (message = 'Opération réussie', title = 'Succès') => {
    Modal.success({
        title: title,
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [message])
        ]),
        okText: 'OK',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {},
    });
}

export const alert_warning = (message = 'Attention', title = 'Avertissement') => {
    Modal.warning({
        title: title,
        content: h('div', {}, [
            h('p', {class: 'text-xs'}, [message])
        ]),
        okText: 'OK',
        class: 'main-modal-wrap',
        icon: null,
        onOk() {},
    });
}

