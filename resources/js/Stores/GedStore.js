import { ref, reactive } from 'vue';

export const gedStore = reactive({
    activeUploads: [],
    
    addUpload(id, fileName) {
        this.activeUploads.unshift({
            id,
            fileName,
            progress: 0,
            status: 'uploading',
            errorMsg: ''
        });
    },
    
    updateUpload(id, data) {
        const index = this.activeUploads.findIndex(u => u.id === id);
        if (index !== -1) {
            this.activeUploads[index] = { ...this.activeUploads[index], ...data };
        }
    },
    
    clearFinished() {
        this.activeUploads = this.activeUploads.filter(u => u.status === 'uploading');
    }
});
