<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import Icon from '@/Components/UI/Icon.vue';
import VisitorBadge from '@/Components/Public/VisitorBadge.vue';

/**
 * The public site's shell, after the legacy ENLOOKUP page: a contact strip,
 * the navigation bar, the page, the agency footer and a back-to-top button.
 * No sign-in links: staff reach ERIS from IMIS.
 */
defineProps({
    links: { type: Object, required: true },
    visitors: { type: Number, default: null },
});

const logo = '/images/csc-logo.png';
const sections = ['how-it-works', 'faq'];
const active = ref('');
const showTop = ref(false);

const onScroll = () => {
    showTop.value = window.scrollY > 300;
    active.value = [...sections].reverse().find((id) => document.getElementById(id) && window.scrollY >= document.getElementById(id).offsetTop - 100) ?? '';
};

onMounted(() => {
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

const toTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });

const navClass = (isActive) => [
    'rounded-md px-3 py-1.5 text-[0.8125rem] font-medium whitespace-nowrap transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-csc-sky',
    isActive ? 'bg-lookup-tint text-csc-sky' : 'text-slate-700 hover:bg-lookup-tint hover:text-csc-sky',
];
</script>

<template>
    <div class="min-h-dvh bg-white font-sans text-slate-700">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:m-2 focus:rounded focus:bg-white focus:px-3 focus:py-2">Skip to content</a>

        <div class="bg-lookup-deep text-[0.7rem] text-white/75">
            <div class="mx-auto flex max-w-[1350px] flex-wrap items-center justify-between gap-2 px-6 py-2">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="flex items-center gap-1.5"><Icon name="phone" size="xs" /> {{ links.phone }}</span>
                    <span class="flex items-center gap-1.5"><Icon name="envelope" size="xs" /> <a :href="`mailto:${links.email}`" class="hover:text-white">{{ links.email }}</a></span>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <span class="flex items-center gap-1.5"><Icon name="clock" size="xs" /> Mon&ndash;Fri, 8:00 AM &ndash; 5:00 PM</span>
                    <a href="#faq" class="hover:text-white">Help &amp; FAQ</a>
                </div>
            </div>
        </div>

        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
            <nav class="mx-auto flex h-16 max-w-[1350px] items-center justify-between gap-4 px-6" aria-label="Primary">
                <a href="/" class="flex items-center gap-3">
                    <img :src="logo" alt="CSC logo" class="h-10 w-auto" />
                    <span class="leading-tight">
                        <strong class="block text-sm font-bold text-lookup-deep">CSC Regional Office VIII</strong>
                        <span class="block text-[0.7rem] text-slate-500">ENLOOKUP (Examinee Number Lookup)</span>
                    </span>
                </a>
                <div class="hidden items-center gap-1 md:flex">
                    <a href="/" :class="navClass(active === '')">Examinee Lookup</a>
                    <a href="#how-it-works" :class="navClass(active === 'how-it-works')">How It Works</a>
                    <a href="#faq" :class="navClass(active === 'faq')">FAQ</a>
                    <a :href="links.ocsergs" target="_blank" rel="noopener" class="ml-2 inline-flex items-center gap-1.5 rounded-md bg-csc-sky px-3.5 py-1.5 text-[0.8125rem] font-semibold text-white transition-colors hover:bg-lookup-dark">
                        <Icon name="externalLink" size="xs" /> OCSERGS<span class="sr-only"> (opens in a new tab)</span>
                    </a>
                </div>
            </nav>
        </header>

        <main id="main">
            <slot />
        </main>

        <footer class="bg-gradient-to-br from-lookup-deep to-[#001d3d] text-white/75">
            <div class="mx-auto max-w-[1350px] px-6 py-12">
                <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <img :src="logo" alt="" class="h-10 w-auto rounded bg-white p-1" />
                            <div class="leading-tight">
                                <strong class="block text-sm text-white">Civil Service Commission</strong>
                                <span class="text-xs">Regional Office No. VIII</span>
                            </div>
                        </div>
                        <p class="mb-2 flex items-start gap-2 text-xs"><Icon name="globe" size="xs" class="mt-0.5 shrink-0" /> Government Center, Palo, Leyte</p>
                        <p class="mb-2 flex items-start gap-2 text-xs"><Icon name="phone" size="xs" class="mt-0.5 shrink-0" /> {{ links.phone }}</p>
                        <p class="mb-2 flex items-start gap-2 text-xs"><Icon name="envelope" size="xs" class="mt-0.5 shrink-0" /> <a :href="`mailto:${links.email}`" class="hover:text-white">{{ links.email }}</a></p>
                        <p class="flex items-start gap-2 text-xs"><Icon name="clock" size="xs" class="mt-0.5 shrink-0" /> Monday &ndash; Thursday &nbsp;|&nbsp; 7:00 AM &ndash; 7:00 PM</p>
                    </div>
                    <div>
                        <h2 class="mb-3 text-xs font-semibold tracking-widest text-white uppercase">Quick Links</h2>
                        <ul class="space-y-2 text-xs">
                            <li><a href="/" class="hover:text-white">Examinee Number Lookup</a></li>
                            <li><a href="#how-it-works" class="hover:text-white">How It Works</a></li>
                            <li><a href="#faq" class="hover:text-white">Frequently Asked Questions</a></li>
                            <li><a :href="links.ocsergs" target="_blank" rel="noopener" class="hover:text-white">OCSERGS &ndash; Rating Verification</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-3 text-xs font-semibold tracking-widest text-white uppercase">Government Links</h2>
                        <ul class="space-y-2 text-xs">
                            <li><a href="https://csc.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Civil Service Commission</a></li>
                            <li><a href="https://www.officialgazette.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Official Gazette</a></li>
                            <li><a href="https://www.gov.ph" target="_blank" rel="noopener" class="hover:text-white">GOV.PH Portal</a></li>
                            <li><a href="https://foi.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Freedom of Information</a></li>
                            <li><a href="https://www.ombudsman.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Office of the Ombudsman</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-3 text-xs font-semibold tracking-widest text-white uppercase">Transparency</h2>
                        <ul class="space-y-2 text-xs">
                            <li><a href="https://csc.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Annual Reports</a></li>
                            <li><a href="https://csc.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Privacy Policy</a></li>
                            <li><a href="https://csc.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Citizen's Charter</a></li>
                            <li><a href="https://csc.gov.ph" target="_blank" rel="noopener" class="hover:text-white">Anti-Red Tape</a></li>
                        </ul>
                    </div>
                </div>

                <div class="my-8 h-px bg-white/10" />

                <div class="flex flex-wrap items-center justify-between gap-4 text-xs">
                    <p>
                        &copy; {{ new Date().getFullYear() }} Civil Service Commission &ndash; Regional Office VIII. All rights reserved.<br />
                        <span class="text-white/55">An Official Website of the Philippine Government</span>
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1"><Icon name="lock" size="xs" /> Secure Connection</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1"><Icon name="checkCircle" size="xs" /> Official Government Portal</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1"><Icon name="globe" size="xs" /> Philippines</span>
                        <VisitorBadge :initial="visitors" />
                    </div>
                </div>
            </div>
        </footer>

        <button
            v-show="showTop"
            type="button"
            class="fixed right-5 bottom-5 z-40 grid h-11 w-11 place-items-center rounded-full bg-csc-sky text-white shadow-lg transition-colors hover:bg-lookup-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-csc-sky focus-visible:ring-offset-2"
            aria-label="Back to top"
            @click="toTop"
        >
            <Icon name="chevronUp" />
        </button>
    </div>
</template>