import { defineStore } from 'pinia';

export const useOrderStore = defineStore('orders', {
    state: () => ({
        userId: 1,
        page: 1,
        per: 20,
        data: [],
        count: 0,
        loading: false,
        error: '',
        createdAt: null,
        isOfflineMode: false,
        // Store the controller here to track active requests
        controller: null
    }),

    actions: {
        async fetchOrders() {
            if (this.controller) this.controller.abort();
            this.controller = new AbortController();

            this.loading = true;
            this.data = []
            this.count = 0;
            this.error = '';
            this.isOfflineMode = false;

            const cacheKey = `orders:u${this.userId}:p${this.page}:per${this.per}`;

            try {
                const q = new URLSearchParams({
                    user_id: String(this.userId),
                    page: String(this.page),
                    per_page: String(this.per)
                });

                const res = await fetch(`http://127.0.0.1:8080/api/orders?${q.toString()}`, {
                    signal: this.controller.signal
                });

                if (!res.ok) throw new Error(`Server Error: ${res.status}`);

                const json = await res.json();

                // Update state and Sync Cache
                this.data = json.data;
                this.count = json.count;
                localStorage.setItem(cacheKey, JSON.stringify(json));

            } catch (e) {
                if (e.name === 'AbortError') return;

                // --- OFFLINE FALLBACK LOGIC ---
                const cachedData = localStorage.getItem(cacheKey);

                if (cachedData) {
                    const json = JSON.parse(cachedData);
                    this.data = json.data;
                    this.count = json.count;
                    this.isOfflineMode = true;
                    this.error = "Displaying offline data (Server unavailable).";
                } else {
                    this.data = [];
                    this.count = 0;
                    this.isOfflineMode = true;
                    this.error = "Connection failed and no cached data available.";
                }
            } finally {
                this.loading = false;
                this.controller = null;
            }
        }
    }
});
