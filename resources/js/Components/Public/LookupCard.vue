<script setup>
import { computed, ref, watch } from 'vue';
import Icon from '@/Components/UI/Icon.vue';
import Button from '@/Components/UI/Button.vue';
import Modal from '@/Components/Feedback/Modal.vue';

/**
 * The lookup form, as on the legacy page: pick the examination, then its date
 * of conduct, then give the name and birth date as registered; the examinee
 * number comes back in a dialog. Calls /api/public/lookup.
 */
const props = defineProps({
    schedules: { type: Array, required: true },
    links: { type: Object, required: true },
});

const title = ref('');
const scheduleId = ref('');
const lastName = ref('');
const firstName = ref('');
const middleName = ref('');
const dateOfBirth = ref('');
const invalid = ref([]);
const loading = ref(false);
const outcome = ref(null); // { kind: 'found' | 'missing' | 'error', ... }

const today = new Date().toISOString().split('T')[0];
const titles = computed(() => [...new Set(props.schedules.map((schedule) => schedule.title))]);
const dates = computed(() => props.schedules.filter((schedule) => schedule.title === title.value));
const ready = computed(() => !!(scheduleId.value && lastName.value.trim() && firstName.value.trim() && dateOfBirth.value));
const step = computed(() => (loading.value || outcome.value?.kind === 'found' ? 3 : title.value ? 2 : 1));

const formatDate = (iso) => {
    const date = new Date(`${iso}T00:00:00`);

    return Number.isNaN(date.getTime()) ? iso : date.toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: '2-digit' });
};

const selectedDate = computed(() => dates.value.find((schedule) => String(schedule.id) === String(scheduleId.value)));

// Changing the examination resets the date; a single date is chosen for you.
watch(title, () => {
    scheduleId.value = dates.value.length === 1 ? String(dates.value[0].id) : '';
});

const fullName = computed(() => {
    const found = outcome.value;

    return [found?.fname, found?.mname ? `${found.mname.charAt(0).toUpperCase()}.` : '', found?.lname].filter(Boolean).join(' ');
});

const submit = async () => {
    invalid.value = Object.entries({ title: title.value, scheduleId: scheduleId.value, lastName: lastName.value.trim(), firstName: firstName.value.trim(), dateOfBirth: dateOfBirth.value })
        .filter(([, value]) => !value)
        .map(([key]) => key);

    if (invalid.value.length) {
        document.getElementById(`lookup-${invalid.value[0]}`)?.focus();

        return;
    }

    loading.value = true;

    try {
        const response = await fetch('/api/public/lookup', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                schedule_id: Number(scheduleId.value),
                last_name: lastName.value.trim(),
                first_name: firstName.value.trim(),
                middle_name: middleName.value.trim(),
                date_of_birth: dateOfBirth.value,
            }),
        });
        const json = await response.json().catch(() => ({}));

        if (response.status === 429) {
            outcome.value = { kind: 'error', message: 'Too many requests. Please wait a moment and try again.' };
        } else if (response.status === 422) {
            outcome.value = { kind: 'error', message: Object.values(json.errors ?? {}).flat().join(' ') || 'Please check the details and try again.' };
        } else if (!response.ok) {
            outcome.value = { kind: 'error', message: `Server error ${response.status}. Please try again later.` };
        } else {
            outcome.value = json.found ? { kind: 'found', ...json } : { kind: 'missing' };
        }
    } catch {
        outcome.value = { kind: 'error', message: 'An error occurred while processing your request. Please check your connection and try again.' };
    } finally {
        loading.value = false;
    }
};

const field =
    'block w-full appearance-none rounded-md border-[1.5px] border-slate-200 bg-slate-50 py-2.5 pr-3 pl-9 text-[0.8rem] font-medium text-lookup-deep placeholder:font-normal placeholder:text-slate-400 focus:border-csc-sky focus:bg-white focus:ring-[3px] focus:ring-csc-sky/15 focus:outline-none disabled:cursor-not-allowed disabled:opacity-60';
const fieldClass = (key) => [field, invalid.value.includes(key) && 'border-red-500! bg-red-50! animate-[shake_0.4s_ease]'];
const label = 'mb-1 block text-[0.7rem] font-semibold tracking-wide text-slate-600 uppercase';
</script>

<template>
    <div class="overflow-hidden rounded-2xl bg-white shadow-2xl shadow-black/30">
        <div class="h-[3px] bg-gradient-to-r from-csc-sky via-lookup-mid to-lookup-light" />

        <div class="border-b border-slate-100 px-6 pt-5 pb-4">
            <div class="flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-lookup-tint text-csc-sky"><Icon name="search" size="sm" /></span>
                <h2 class="text-lg font-bold text-lookup-deep">Examinee Number Lookup</h2>
            </div>
            <p class="mt-1 text-xs text-slate-500">All fields are required. Select your exam first.</p>
        </div>

        <div class="px-6 py-5">
            <ol class="mb-5 flex items-center gap-2 text-[0.7rem] font-medium text-slate-400" aria-label="Progress">
                <template v-for="(name, index) in ['Select Exam', 'Your Details', 'Get Number']" :key="name">
                    <li class="flex items-center gap-1.5" :class="{ 'text-csc-sky': step === index + 1, 'text-emerald-600': step > index + 1 }" :aria-current="step === index + 1 ? 'step' : undefined">
                        <span class="grid h-5 w-5 place-items-center rounded-full text-[0.65rem] font-bold" :class="step === index + 1 ? 'bg-csc-sky text-white' : step > index + 1 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500'">
                            <Icon v-if="step > index + 1" name="check" size="xs" />
                            <template v-else>{{ index + 1 }}</template>
                        </span>
                        {{ name }}
                    </li>
                    <li v-if="index < 2" class="h-px flex-1 bg-slate-200" aria-hidden="true" />
                </template>
            </ol>

            <form class="space-y-3.5" novalidate autocomplete="off" @submit.prevent="submit">
                <div>
                    <label for="lookup-title" :class="label">Exam Type <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <Icon name="documentText" size="sm" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
                        <select id="lookup-title" v-model="title" :class="fieldClass('title')" required @change="invalid = invalid.filter((key) => key !== 'title')">
                            <option value="">&mdash; Select Examination &mdash;</option>
                            <option v-for="name in titles" :key="name" :value="name">{{ name }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="lookup-scheduleId" :class="label">Date of Conduct <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <Icon name="calendar" size="sm" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
                        <select id="lookup-scheduleId" v-model="scheduleId" :class="fieldClass('scheduleId')" :disabled="!title" required @change="invalid = invalid.filter((key) => key !== 'scheduleId')">
                            <option value="">{{ title ? '— Select Date —' : '— Select Exam Type First —' }}</option>
                            <option v-for="schedule in dates" :key="schedule.id" :value="String(schedule.id)">{{ formatDate(schedule.date) }}</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-1 text-[0.65rem] font-semibold tracking-widest text-slate-400 uppercase">
                    <span class="h-px flex-1 bg-slate-200" /> Your Information <span class="h-px flex-1 bg-slate-200" />
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="lookup-lastName" :class="label">Last Name <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <Icon name="user" size="sm" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
                            <input id="lookup-lastName" v-model="lastName" type="text" maxlength="100" placeholder="Dela Cruz" :class="fieldClass('lastName')" required @input="invalid = invalid.filter((key) => key !== 'lastName')" />
                        </div>
                    </div>
                    <div>
                        <label for="lookup-firstName" :class="label">First Name <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <Icon name="user" size="sm" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
                            <input id="lookup-firstName" v-model="firstName" type="text" maxlength="100" placeholder="Juan" :class="fieldClass('firstName')" required @input="invalid = invalid.filter((key) => key !== 'firstName')" />
                        </div>
                    </div>
                    <div>
                        <label for="lookup-middleName" :class="label">Middle Name</label>
                        <div class="relative">
                            <Icon name="users" size="sm" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
                            <input id="lookup-middleName" v-model="middleName" type="text" maxlength="100" placeholder="Santos" :class="field" />
                        </div>
                    </div>
                    <div>
                        <label for="lookup-dateOfBirth" :class="label">Date of Birth <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <Icon name="calendar" size="sm" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
                            <input id="lookup-dateOfBirth" v-model="dateOfBirth" type="date" :max="today" :class="fieldClass('dateOfBirth')" required @input="invalid = invalid.filter((key) => key !== 'dateOfBirth')" />
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-1 flex w-full items-center justify-center gap-2 rounded-md bg-csc-sky px-4 py-3 text-sm font-semibold text-white transition hover:-translate-y-px hover:bg-lookup-dark hover:shadow-lg hover:shadow-csc-sky/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-csc-sky focus-visible:ring-offset-2 disabled:translate-y-0 disabled:cursor-not-allowed disabled:opacity-55 disabled:shadow-none"
                    :disabled="!ready || loading"
                >
                    <span v-if="loading" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white" aria-hidden="true" />
                    <Icon v-else name="search" size="sm" />
                    {{ loading ? 'Searching…' : 'Search My Examinee Number' }}
                </button>
            </form>
        </div>

        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50 px-6 py-3 text-[0.7rem] text-slate-500">
            <span class="inline-flex items-center gap-1.5"><Icon name="lock" size="xs" /> Encrypted Connection</span>
            <a href="#faq" class="inline-flex items-center gap-1.5 hover:text-csc-sky"><Icon name="questionMark" size="xs" /> Need help?</a>
        </div>

        <Modal
            :open="outcome !== null"
            :title="outcome?.kind === 'found' ? 'Examinee Found!' : outcome?.kind === 'missing' ? 'No Record Found' : 'Request Failed'"
            :tone="outcome?.kind === 'found' ? 'success' : outcome?.kind === 'missing' ? 'neutral' : 'danger'"
            :icon="outcome?.kind === 'found' ? 'checkCircle' : outcome?.kind === 'missing' ? 'exclamation' : 'xCircle'"
            @close="outcome = null"
        >
            <div v-if="outcome?.kind === 'found'" class="text-center">
                <p class="text-xs font-semibold tracking-widest text-slate-500 uppercase">Official Examinee Number</p>
                <p class="my-2 text-4xl font-extrabold tracking-wider text-csc-sky tabular-nums" data-autofocus tabindex="-1">{{ outcome.examinee_number }}</p>
                <p class="text-base font-semibold text-lookup-deep">{{ fullName }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ title }} &nbsp;&middot;&nbsp; {{ selectedDate ? formatDate(selectedDate.date) : '' }}</p>
                <div class="mt-4 flex items-start gap-2 rounded-md bg-lookup-tint p-3 text-left text-xs text-slate-600">
                    <Icon name="info" size="sm" class="mt-0.5 shrink-0 text-csc-sky" />
                    <p>Use this number to verify your examination rating on <strong>OCSERGS</strong> at <strong>ocsergs.csc.gov.ph</strong>. Please take note of it.</p>
                </div>
            </div>
            <div v-else-if="outcome?.kind === 'missing'" class="text-sm leading-relaxed text-slate-500">
                <p>No matching examinee was found for the details you provided.</p>
                <p class="mt-3">
                    Please verify that your <strong>Exam Title</strong>, <strong>Date of Conduct</strong>, full name, and <strong>Date of Birth</strong> are entered exactly as registered.
                    Contact <a :href="`mailto:${links.email}`" class="text-csc-sky underline">{{ links.email }}</a> if the issue persists.
                </p>
            </div>
            <p v-else-if="outcome" class="text-sm text-slate-600">{{ outcome.message }}</p>
            <template #footer>
                <Button :variant="outcome?.kind === 'found' ? 'success' : 'secondary'" @click="outcome = null">
                    {{ outcome?.kind === 'found' ? 'Got It' : outcome?.kind === 'missing' ? 'Try Again' : 'Close' }}
                </Button>
            </template>
        </Modal>
    </div>
</template>