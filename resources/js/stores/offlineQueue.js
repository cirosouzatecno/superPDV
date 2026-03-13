import { defineStore } from 'pinia';
import Dexie from 'dexie';

const db = new Dexie('superpdv');
db.version(1).stores({
    outbox: '++id, type, created_at',
});

export const useOfflineQueueStore = defineStore('offlineQueue', {
    state: () => ({
        pending: [],
    }),
    actions: {
        async enqueue(event) {
            await db.outbox.add({
                ...event,
                created_at: new Date().toISOString(),
            });
            await this.load();
        },
        async load() {
            this.pending = await db.outbox.toArray();
        },
        async clear() {
            await db.outbox.clear();
            this.pending = [];
        },
    },
});
