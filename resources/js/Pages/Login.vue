<template>
    <main class="min-h-screen bg-slate-50 p-10">
        <section class="mx-auto max-w-md rounded-2xl bg-white p-8 shadow">
            <h1 class="text-2xl font-semibold">Login Operador</h1>
            <form class="mt-6 space-y-4">
                <label class="block">
                    <span class="text-sm text-slate-600">Email</span>
                    <input class="mt-1 w-full rounded border border-slate-200 px-3 py-2" type="email" />
                </label>
                <label class="block">
                    <span class="text-sm text-slate-600">Senha</span>
                    <input class="mt-1 w-full rounded border border-slate-200 px-3 py-2" type="password" />
                </label>
                <button class="w-full rounded bg-orange-500 px-4 py-2 text-white" type="button">Entrar</button>
            </form>
        </section>
    </main>
</template>
