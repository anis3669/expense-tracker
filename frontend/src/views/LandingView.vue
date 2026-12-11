<script setup>
import { owner, features, stack, endpoints, highlights } from '../data/portfolio'

const nav = [['Features', '#features'], ['Tech stack', '#stack'], ['API', '#api'], ['Contact', '#contact']]
const bars = [40, 65, 50, 80, 55, 90]
</script>

<template>
  <div>
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/80 backdrop-blur">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="#top" class="text-lg font-bold text-indigo-600">💸 Spendly</a>
        <nav class="hidden gap-6 text-sm font-medium text-slate-600 md:flex">
          <a v-for="[label, href] in nav" :key="href" :href="href" class="hover:text-indigo-600">{{ label }}</a>
        </nav>
        <div class="flex gap-2">
          <RouterLink to="/login" class="btn-secondary">Sign in</RouterLink>
          <RouterLink to="/register" class="btn-primary hidden sm:inline-flex">Get started</RouterLink>
        </div>
      </div>
    </header>

    <section id="top" class="bg-gradient-to-b from-indigo-50 to-slate-50">
      <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 md:grid-cols-2 md:py-24">
        <div>
          <p class="mb-3 inline-block rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Portfolio project · Full-stack</p>
          <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">Track every rupee, dollar and cent.</h1>
          <p class="mt-4 text-lg text-slate-600">
            Spendly is a full-stack expense tracker built by <strong>{{ owner.name }}</strong>, a {{ owner.role }}.
            Vue 3 + Pinia on the front, a Laravel REST API and MySQL on the back.
          </p>
          <div class="mt-8 flex flex-wrap gap-3">
            <RouterLink to="/login" class="btn-primary !px-6 !py-3">Try the live demo</RouterLink>
            <a :href="owner.github" target="_blank" rel="noopener" class="btn-secondary !px-6 !py-3">View source on GitHub</a>
          </div>
          <p class="mt-3 text-xs text-slate-500">Demo login is one click on the sign-in page.</p>
        </div>

        <!-- decorative dashboard preview -->
        <div class="card shadow-xl" aria-hidden="true">
          <div class="grid grid-cols-3 gap-3 text-center text-xs">
            <div class="rounded-lg bg-emerald-50 p-3"><p class="text-slate-500">Income</p><p class="text-lg font-bold text-emerald-600">$3,640</p></div>
            <div class="rounded-lg bg-rose-50 p-3"><p class="text-slate-500">Expenses</p><p class="text-lg font-bold text-rose-600">$2,115</p></div>
            <div class="rounded-lg bg-indigo-50 p-3"><p class="text-slate-500">Balance</p><p class="text-lg font-bold text-indigo-600">$1,525</p></div>
          </div>
          <div class="mt-5 flex h-36 items-end gap-3">
            <div v-for="(h, i) in bars" :key="i" class="flex flex-1 items-end gap-1">
              <div class="w-1/2 rounded-t bg-emerald-400" :style="{ height: h + '%' }"></div>
              <div class="w-1/2 rounded-t bg-rose-400" :style="{ height: h * 0.7 + '%' }"></div>
            </div>
          </div>
          <div class="mt-4 space-y-2">
            <div v-for="[n, p, c] in [['Food & Dining', 72, 'bg-amber-500'], ['Transport', 40, 'bg-emerald-500'], ['Shopping', 105, 'bg-rose-500']]" :key="n">
              <div class="flex justify-between text-xs"><span>{{ n }}</span><span class="text-slate-500">{{ p }}%</span></div>
              <div class="h-1.5 rounded-full bg-slate-100"><div class="h-full rounded-full" :class="c" :style="{ width: Math.min(p, 100) + '%' }"></div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="features" class="mx-auto max-w-6xl px-4 py-16">
      <h2 class="text-3xl font-bold">What it does</h2>
      <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="f in features" :key="f.title" class="card">
          <div class="text-2xl">{{ f.icon }}</div>
          <h3 class="mt-3 font-semibold">{{ f.title }}</h3>
          <p class="mt-1 text-sm text-slate-600">{{ f.text }}</p>
        </div>
      </div>
    </section>

    <section id="stack" class="bg-white py-16">
      <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">Tech stack</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
          <div v-for="g in stack" :key="g.group">
            <h3 class="mb-3 font-semibold text-indigo-600">{{ g.group }}</h3>
            <div class="flex flex-wrap gap-2">
              <span v-for="i in g.items" :key="i" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-sm">{{ i }}</span>
            </div>
          </div>
        </div>
        <h3 class="mt-12 text-xl font-bold">Engineering highlights</h3>
        <ul class="mt-4 space-y-3 text-slate-600">
          <li v-for="h in highlights" :key="h" class="flex gap-3"><span class="text-emerald-500">✔</span>{{ h }}</li>
        </ul>
      </div>
    </section>

    <section id="api" class="mx-auto max-w-6xl px-4 py-16">
      <h2 class="text-3xl font-bold">REST API</h2>
      <p class="mt-2 text-slate-600">All routes except register and login need a <code class="rounded bg-slate-200 px-1">Bearer</code> token.</p>
      <div class="card mt-6 overflow-x-auto !p-0">
        <table class="w-full text-left text-sm">
          <tbody class="divide-y divide-slate-100">
            <tr v-for="[m, path, desc] in endpoints" :key="path">
              <td class="px-4 py-3"><span class="rounded bg-indigo-100 px-2 py-0.5 font-mono text-xs font-bold text-indigo-700">{{ m }}</span></td>
              <td class="px-4 py-3 font-mono text-xs">{{ path }}</td>
              <td class="px-4 py-3 text-slate-600">{{ desc }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <section id="contact" class="bg-indigo-600 py-16 text-center text-white">
      <h2 class="text-3xl font-bold">Let's build something together</h2>
      <p class="mt-2 text-indigo-100">Built by {{ owner.name }} · {{ owner.role }}</p>
      <div class="mt-6 flex justify-center gap-3">
        <a v-if="owner.email" :href="'mailto:' + owner.email" class="btn bg-white text-indigo-700 hover:bg-indigo-50">Email me</a>
        <a :href="owner.github" target="_blank" rel="noopener" class="btn border border-white/60 text-white hover:bg-white/10">GitHub</a>
      </div>
    </section>

    <footer class="py-6 text-center text-sm text-slate-500">© {{ new Date().getFullYear() }} {{ owner.name }}. Built with Vue, Laravel, Tailwind &amp; MySQL.</footer>
  </div>
</template>
