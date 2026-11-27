<x-app-layout>
    <x-slot:title>REST API Produk</x-slot:title>
    <x-slot:header>REST API Produk</x-slot:header>

    <div class="space-y-6"
         x-data="{
             email: 'admin@crumb.co',
             password: 'password123',
             token: '',
             loadingToken: false,
             loadingApi: false,
             apiMethod: 'GET',
             apiPath: '/api/products',
             apiBody: '',
             responseStatus: null,
             responseJson: '',
             async generateToken() {
                 this.loadingToken = true;
                 try {
                     const res = await fetch('/api/tokens', {
                         method: 'POST',
                         headers: {
                             'Content-Type': 'application/json',
                             'Accept': 'application/json'
                         },
                         body: JSON.stringify({
                             email: this.email,
                             password: this.password,
                             device_name: 'crumb-api-docs'
                         })
                     });
                     const data = await res.json();
                     this.responseStatus = res.status;
                     this.responseJson = JSON.stringify(data, null, 2);
                     if (data.success && data.data?.token) {
                         this.token = data.data.token;
                         window.dispatchEvent(new CustomEvent('toast', {
                             detail: { message: 'Bearer Token Sanctum berhasil dibuat!', type: 'success' }
                         }));
                     } else {
                         window.dispatchEvent(new CustomEvent('toast', {
                             detail: { message: data.message || 'Gagal membuat token.', type: 'error' }
                         }));
                     }
                 } catch (e) {
                     this.responseJson = 'Error: ' + e.message;
                 } finally {
                     this.loadingToken = false;
                 }
             },
             async sendApiRequest(method = null, path = null) {
                 if (method) this.apiMethod = method;
                 if (path) this.apiPath = path;
                 this.loadingApi = true;
                 try {
                     const headers = { 'Accept': 'application/json' };
                     if (this.token) {
                         headers['Authorization'] = 'Bearer ' + this.token;
                     }
                     const options = { method: this.apiMethod, headers };
                     if (['POST', 'PUT', 'PATCH'].includes(this.apiMethod) && this.apiBody.trim() !== '') {
                         headers['Content-Type'] = 'application/json';
                         options.body = this.apiBody;
                     }
                     const res = await fetch(this.apiPath, options);
                     const data = await res.json();
                     this.responseStatus = res.status;
                     this.responseJson = JSON.stringify(data, null, 2);
                 } catch (e) {
                     this.responseJson = 'Error: ' + e.message;
                 } finally {
                     this.loadingApi = false;
                 }
             }
         }">

        <div class="rounded-3xl bg-gradient-to-br from-pastel-purple-light via-cream-light to-ash p-6 sm:p-8 border border-pastel-purple/50 shadow-xs">
            <h1 class="text-xl sm:text-2xl font-bold text-plum-ink font-serif">REST API &amp; Interactive Tester Crumb &amp; Co.</h1>
            <p class="mt-1.5 text-sm text-ash-text">
                Endpoint JSON dilindungi dengan autentikasi <strong>Laravel Sanctum (Bearer Token)</strong> dan rate limiting. Buat token &amp; uji endpoint langsung di bawah ini.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Token Generator -->
            <div class="rounded-3xl bg-card-white p-6 border border-ash-border shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-pastel-purple-light text-plum-accent text-xs font-bold">
                        POST /api/tokens
                    </span>
                    <span class="text-[11px] font-medium text-ash-text">Sanctum Auth</span>
                </div>
                <h2 class="text-base font-bold text-plum-ink font-serif">1. Generate Bearer Token</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-ash-text mb-1">Email</label>
                        <input type="email" x-model="email"
                               class="w-full rounded-xl border border-ash-border px-3 py-2 text-sm bg-cream-light text-plum-ink focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ash-text mb-1">Password</label>
                        <input type="password" x-model="password"
                               class="w-full rounded-xl border border-ash-border px-3 py-2 text-sm bg-cream-light text-plum-ink focus:border-plum-accent focus:ring-2 focus:ring-pastel-purple/40">
                    </div>
                </div>

                <button @click="generateToken()" :disabled="loadingToken" type="button"
                        class="w-full py-2.5 px-4 rounded-xl bg-plum-accent hover:bg-plum-accent-hover text-white text-sm font-semibold shadow-sm transition cursor-pointer disabled:opacity-60">
                    <span x-show="!loadingToken">Generate Sanctum Token</span>
                    <span x-show="loadingToken" x-cloak>Membuat Token...</span>
                </button>

                <div x-show="token" x-cloak class="p-3 rounded-2xl bg-ash border border-ash-border space-y-1">
                    <p class="text-[11px] font-semibold text-plum-accent">Bearer Token Aktif:</p>
                    <p class="font-mono text-xs text-plum-ink break-all" x-text="token"></p>
                </div>
            </div>

            <!-- Endpoint Reference & Quick Test -->
            <div class="rounded-3xl bg-card-white p-6 border border-ash-border shadow-xs space-y-4">
                <span class="inline-flex px-3 py-1 rounded-xl bg-ash text-plum-ink border border-ash-border text-xs font-bold">
                    Authorization: Bearer &lt;TOKEN&gt;
                </span>
                <h2 class="text-base font-bold text-plum-ink font-serif">2. Uji Endpoint Produk</h2>

                <div class="flex flex-wrap gap-2">
                    <button @click="sendApiRequest('GET', '/api/products')" type="button"
                            class="px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-xs font-semibold transition cursor-pointer">
                        GET /api/products
                    </button>
                    <button @click="sendApiRequest('GET', '/api/products?low_stock=1')" type="button"
                            class="px-3 py-1.5 rounded-xl bg-pastel-purple-light hover:bg-pastel-purple-soft text-plum-deep text-xs font-semibold transition cursor-pointer">
                        GET Stok Menipis
                    </button>
                    <button @click="sendApiRequest('GET', '/api/products/1')" type="button"
                            class="px-3 py-1.5 rounded-xl bg-ash hover:bg-ash-dark text-plum-ink text-xs font-semibold transition cursor-pointer">
                        GET /api/products/1
                    </button>
                    <button @click="sendApiRequest('GET', '/api/user')" type="button"
                            class="px-3 py-1.5 rounded-xl bg-cream-dark hover:bg-pastel-purple-light text-plum-ink text-xs font-semibold transition cursor-pointer">
                        GET /api/user
                    </button>
                </div>

                <ul class="text-xs text-plum-ink space-y-1.5 font-mono pt-2 border-t border-ash">
                    <li><strong class="text-emerald-700">GET</strong> /api/products &mdash; Daftar + filter (?search, ?category_id, ?status, ?low_stock=1)</li>
                    <li><strong class="text-emerald-700">GET</strong> /api/products/{id} &mdash; Detail produk</li>
                    <li><strong class="text-plum-accent">POST</strong> /api/products &mdash; Tambah produk baru</li>
                    <li><strong class="text-amber-700">PUT/PATCH</strong> /api/products/{id} &mdash; Update produk</li>
                    <li><strong class="text-rose-700">DELETE</strong> /api/products/{id} &mdash; Soft delete produk</li>
                </ul>
            </div>
        </div>

        <!-- Live JSON Response Viewer -->
        <div class="rounded-3xl bg-card-white p-6 border border-ash-border shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-plum-ink font-serif">Respons JSON Langsung</h3>
                <template x-if="responseStatus !== null">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                          :class="responseStatus >= 200 && responseStatus < 300 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700'"
                          x-text="'HTTP ' + responseStatus"></span>
                </template>
            </div>
            <pre class="p-4 rounded-2xl bg-plum-ink text-cream text-xs overflow-x-auto max-h-96"><code x-text="responseJson || '// Klik Generate Sanctum Token lalu klik salah satu tombol GET di atas untuk melihat respons JSON.'"></code></pre>
        </div>
    </div>
</x-app-layout>
