<script setup>
import { useOfflineQueueStore } from '../../stores/offlineQueue';

const offlineQueue = useOfflineQueueStore();
offlineQueue.load();
</script>

<template>
    <main class="min-h-screen bg-slate-100 p-6">
        <section class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[2fr_1fr]">
            <div class="rounded-2xl bg-white p-6 shadow">
                <h1 class="text-2xl font-semibold">Venda Rapida</h1>
                <div class="mt-4">
                    <input class="w-full rounded border border-slate-200 px-3 py-2" placeholder="Leia o codigo de barras" />
                </div>
                <div class="mt-6 rounded border border-dashed border-slate-200 p-4 text-slate-500">
                    Lista de itens da venda (stub)
                </div>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow">
                <h2 class="text-xl font-semibold">Pagamentos</h2>
                <div class="mt-4 space-y-3">
                    <button class="w-full rounded bg-emerald-500 px-4 py-2 text-white">PIX</button>
                    <button class="w-full rounded bg-slate-900 px-4 py-2 text-white">TEF</button>
                    <button class="w-full rounded border border-slate-200 px-4 py-2">Dinheiro</button>
                </div>
                <div class="mt-6 border-t pt-4">
                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Total</span>
                        <span>R$ 0,00</span>
                    </div>
                    <button class="mt-4 w-full rounded bg-orange-500 px-4 py-2 text-white">Finalizar Venda</button>
                </div>
            </div>
        </section>
    </main>
</template>
