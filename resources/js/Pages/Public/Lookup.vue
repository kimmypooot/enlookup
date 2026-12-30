<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import LookupCard from '@/Components/Public/LookupCard.vue';
import FaqList from '@/Components/Public/FaqList.vue';
import Icon from '@/Components/UI/Icon.vue';
import Button from '@/Components/UI/Button.vue';
import Modal from '@/Components/Feedback/Modal.vue';
import { vReveal } from '@/Composables/useReveal';

defineProps({
    schedules: { type: Array, required: true },
    visitors: { type: Number, default: null },
    links: { type: Object, required: true },
});

// The Data Privacy Act notice must be accepted to use the page, as on the legacy site.
const agreed = ref(false);
const logos = [
    { src: '/images/csc-logo.png', alt: 'CSC logo' },
    { src: '/images/bagong_pilipinas.png', alt: 'Bagong Pilipinas logo' },
    { src: '/images/lingkod_bayani.png', alt: 'Lingkod Bayani logo' },
];
const pills = [
    { icon: 'shield', tone: 'bg-blue-50 text-csc-sky', title: 'Secure & Private', text: 'Your data is encrypted and never stored beyond this session.' },
    { icon: 'activity', tone: 'bg-emerald-50 text-emerald-600', title: 'Instant Results', text: 'Real-time lookup from the official CSC RO VIII database.' },
    { icon: 'clock', tone: 'bg-amber-50 text-amber-600', title: 'Available 24/7', text: 'Access your examinee number anytime, anywhere.' },
    { icon: 'checkCircle', tone: 'bg-purple-50 text-purple-600', title: 'Official Source', text: 'Authoritative records from the Civil Service Commission.' },
];
const steps = [
    { n: '01', icon: 'documentText', title: 'Select Your Exam', text: 'Choose the correct Civil Service Examination title (e.g., Professional or Sub-Professional) and its specific date of conduct. Selecting the right exam ensures accurate results.' },
    { n: '02', icon: 'user', title: 'Enter Your Details', text: 'Provide your Last Name, First Name, Middle Name, and Date of Birth exactly as registered during the exam application. Even minor spelling differences may affect results.' },
    { n: '03', icon: 'clipboard', title: 'Receive Your Number', text: 'Your official 6-digit examinee number will be displayed on screen. Take note of this number: it is required to check your examination rating on the OCSERGS platform.' },
];
</script>

<template>
    <Head title="Examinee Number Lookup" />

    <PublicLayout :links="links" :visitors="visitors">
        <section
            class="relative overflow-hidden bg-cover bg-center px-6 py-16 lg:py-20"
            style="background-image: linear-gradient(135deg, rgba(3, 4, 94, 0.8) 0%, rgba(2, 62, 110, 0.85) 50%, rgba(3, 4, 94, 0.8) 100%), url('/images/exam_hero_bg.jpg')"
        >
            <div class="pointer-events-none absolute inset-0" style="background-image: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.04) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(0, 150, 199, 0.22) 0%, transparent 45%), radial-gradient(circle at 60% 80%, rgba(0, 119, 182, 0.28) 0%, transparent 40%)" aria-hidden="true" />
            <div class="relative mx-auto grid max-w-[1350px] items-center gap-12 lg:grid-cols-[1fr_480px] lg:gap-16">
                <div>
                    <div class="mb-5 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[0.65rem] font-semibold tracking-widest text-white/90 uppercase backdrop-blur">
                        <Icon name="shield" size="xs" class="text-lookup-amber" />
                        Official CSC RO VIII Portal
                    </div>

                    <div class="mb-5 flex items-center gap-4">
                        <img v-for="logo in logos" :key="logo.src" :src="logo.src" :alt="logo.alt" class="h-14 w-auto select-none" draggable="false" />
                    </div>

                    <h1 class="text-[clamp(1.8rem,4vw,3rem)] leading-tight font-extrabold tracking-tight text-white">
                        Retrieve Your<br />
                        <span class="text-lookup-pale">Examinee Number</span>
                    </h1>
                    <p class="mt-4 mb-7 max-w-[520px] text-[0.95rem] leading-relaxed text-white/75">
                        Look up your officially assigned examinee number required for verifying your Civil Service Examination ratings through the OCSERGS online system.
                    </p>

                    <div class="flex max-w-[540px] items-start gap-3 rounded-md border border-lookup-amber/30 bg-lookup-amber/15 px-4 py-3.5">
                        <Icon name="info" class="mt-0.5 shrink-0 text-lookup-amber" />
                        <p class="text-xs leading-normal text-white/80">
                            <strong class="font-semibold text-white">Important:</strong> Your examinee number retrieved here is required to access your examination ratings on the
                            <strong class="font-semibold text-white">Online Civil Service Examination Rating Generation System (OCSERGS)</strong>. Keep it on record.
                        </p>
                    </div>

                    <ol class="mt-7 flex flex-wrap items-center gap-2.5 text-[0.72rem] font-medium text-white/70">
                        <template v-for="(name, index) in ['Select Exam', 'Enter Details', 'Get Number']" :key="name">
                            <li class="flex items-center gap-2">
                                <span class="grid h-[22px] w-[22px] place-items-center rounded-full border border-white/25 bg-white/15 text-[0.65rem] font-bold text-white">{{ index + 1 }}</span>
                                {{ name }}
                            </li>
                            <li v-if="index < 2" aria-hidden="true"><Icon name="chevronRight" size="xs" class="text-white/40" /></li>
                        </template>
                    </ol>
                </div>

                <LookupCard :schedules="schedules" :links="links" />
            </div>
        </section>

        <div class="border-b border-slate-200 bg-lookup-tint/40 px-6 py-8">
            <div class="mx-auto grid max-w-[1350px] gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="(pill, index) in pills" :key="pill.title" v-reveal="index * 0.1" class="flex items-start gap-3.5 rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg" :class="pill.tone"><Icon :name="pill.icon" /></span>
                    <p class="text-xs leading-snug text-slate-500">
                        <strong class="mb-0.5 block text-[0.82rem] text-lookup-deep">{{ pill.title }}</strong>
                        {{ pill.text }}
                    </p>
                </div>
            </div>
        </div>

        <section id="how-it-works" class="scroll-mt-20 px-6 py-16">
            <div v-reveal class="mx-auto mb-10 max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-widest text-csc-sky uppercase">How It Works</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-lookup-deep">Three Simple Steps</h2>
                <p class="mt-2 text-sm text-slate-500">Retrieve your official examinee number in under a minute. No registration required.</p>
            </div>
            <div v-reveal="0.15" class="mx-auto grid max-w-[1350px] gap-px overflow-hidden rounded-xl border border-slate-200 bg-slate-200 md:grid-cols-3">
                <div v-for="step in steps" :key="step.n" class="relative bg-white px-7 py-8">
                    <span class="absolute top-4 right-5 text-5xl font-black text-lookup-tint select-none" aria-hidden="true">{{ step.n }}</span>
                    <div class="relative mb-3 flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-lg bg-lookup-tint text-csc-sky"><Icon :name="step.icon" /></span>
                        <h3 class="text-sm font-bold text-lookup-deep">{{ step.title }}</h3>
                    </div>
                    <p class="relative text-[0.8rem] leading-relaxed text-slate-500">{{ step.text }}</p>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-[1350px] px-6">
            <div v-reveal class="relative flex flex-wrap items-center gap-6 overflow-hidden rounded-xl bg-gradient-to-br from-lookup-deep to-[#001d3d] p-8 text-white">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-white/10 text-lookup-amber"><Icon name="checkCircle" size="lg" /></span>
                <div class="min-w-64 flex-1">
                    <p class="text-[0.65rem] font-semibold tracking-widest text-lookup-amber uppercase">Why You Need This</p>
                    <h3 class="mt-1 text-lg font-bold">Your Examinee Number is Required for OCSERGS</h3>
                    <p class="mt-2 text-[0.8rem] leading-relaxed text-white/75">
                        The <strong class="text-white">Online Civil Service Examination Rating Generation System (OCSERGS)</strong> is the official platform for verifying your Civil Service Examination results. To access your rating, you must enter your examinee number, which can only be retrieved here through the official CSC RO VIII Examinee Lookup portal.
                    </p>
                </div>
                <a :href="links.ocsergs" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-md bg-lookup-amber px-5 py-2.5 text-sm font-semibold text-lookup-deep transition-colors hover:bg-amber-300">
                    <Icon name="externalLink" size="sm" /> Go to OCSERGS<span class="sr-only"> (opens in a new tab)</span>
                </a>
            </div>
        </div>

        <section id="faq" class="scroll-mt-20 px-6 py-16">
            <div class="mx-auto grid max-w-[1350px] gap-10 lg:grid-cols-[380px_1fr]">
                <div v-reveal>
                    <p class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-widest text-csc-sky uppercase"><Icon name="questionMark" size="xs" /> Support</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-lookup-deep">Frequently Asked Questions</h2>
                    <p class="mt-3 text-sm text-slate-500">Find quick answers to the most common questions about the Examinee Number Lookup portal and the OCSERGS rating verification system.</p>
                    <div class="mt-6 rounded-lg border border-slate-200 bg-lookup-tint/50 p-4 text-sm text-slate-600">
                        <p>Can't find what you're looking for? Contact the CSC RO VIII office directly.</p>
                        <a :href="`mailto:${links.email}`" class="mt-2 inline-flex items-center gap-2 font-medium text-csc-sky hover:underline"><Icon name="envelope" size="sm" /> {{ links.email }}</a>
                    </div>
                </div>
                <div v-reveal="0.1"><FaqList :links="links" /></div>
            </div>
        </section>

        <Modal :open="!agreed" title="Data Privacy Notice" tone="primary" icon="info" size="lg" @close="() => {}">
            <div class="space-y-3 text-sm leading-relaxed text-slate-600">
                <p>
                    In compliance with <strong>Republic Act No. 10173</strong> (<strong>Data Privacy Act of 2012</strong>), the personal data you provide will be collected and processed solely for purposes related to the examination process and service improvement.
                </p>
                <p>Your information will be handled with strict confidentiality and will not be disclosed to any third party without your explicit consent, unless required by law.</p>
            </div>
            <template #footer>
                <Button data-autofocus @click="agreed = true">
                    <Icon name="checkCircle" size="sm" />
                    I Agree and Proceed
                </Button>
            </template>
        </Modal>
    </PublicLayout>
</template>