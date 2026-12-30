<script setup>
import { ref } from 'vue';
import Icon from '@/Components/UI/Icon.vue';

/**
 * The legacy page's eight questions, as an accordion with one open at a time.
 */
defineProps({
    links: { type: Object, required: true },
});

const open = ref(0);
const toggle = (index) => (open.value = open.value === index ? null : index);

const questions = [
    { q: 'What is the Examinee Number Lookup portal?', id: 'what' },
    { q: 'Why do I need my examinee number?', id: 'why' },
    { q: 'Why must I select an Exam Title and Date of Conduct?', id: 'select' },
    { q: 'The system says "No Record Found." What should I do?', id: 'missing' },
    { q: 'Is my personal information safe when using this portal?', id: 'safe' },
    { q: 'My name has a special character or suffix (e.g., Jr., III). How do I enter it?', id: 'suffix' },
    { q: "I don't have a middle name. What should I enter?", id: 'middle' },
    { q: 'How long does the lookup take?', id: 'speed' },
];
</script>

<template>
    <div class="space-y-3">
        <div v-for="(item, index) in questions" :key="item.id" class="overflow-hidden rounded-md border bg-white transition" :class="open === index ? 'border-csc-sky ring-[3px] ring-csc-sky/15' : 'border-slate-200'">
            <h3>
                <button
                    type="button"
                    class="flex w-full items-center justify-between gap-3 px-4 py-3.5 text-left text-sm font-semibold text-lookup-deep focus:outline-none focus-visible:bg-lookup-tint"
                    :aria-expanded="open === index"
                    :aria-controls="`faq-${item.id}`"
                    @click="toggle(index)"
                >
                    <span class="flex items-center gap-3">
                        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-lookup-tint text-xs font-bold text-csc-sky">{{ index + 1 }}</span>
                        {{ item.q }}
                    </span>
                    <Icon name="chevronDown" size="sm" class="shrink-0 text-slate-400 transition-transform" :class="{ 'rotate-180': open === index }" />
                </button>
            </h3>
            <div v-show="open === index" :id="`faq-${item.id}`" class="border-t border-slate-100 px-4 py-4 text-[0.82rem] leading-relaxed text-slate-600">
                <template v-if="item.id === 'what'">
                    The Examinee Number Lookup portal is an official online tool provided by the Civil Service Commission Regional Office VIII (CSC RO VIII) that allows civil service examinees to retrieve their officially assigned examinee number. This number is a unique identifier linked to your exam registration record and is required to access your examination ratings through the OCSERGS system.
                </template>
                <template v-else-if="item.id === 'why'">
                    <p>
                        Your examinee number is <strong>mandatory</strong> for verifying your Civil Service Examination rating on the OCSERGS (Online Civil Service Examination Rating Generation System). Without it, you cannot access your official examination results online. Keep this number in a safe place for future reference.
                    </p>
                    <p class="mt-3 inline-flex items-center gap-1.5 rounded bg-lookup-tint px-2.5 py-1 text-xs font-medium text-csc-sky"><Icon name="externalLink" size="xs" /> Access OCSERGS at: ocsergs.csc.gov.ph</p>
                </template>
                <template v-else-if="item.id === 'select'">
                    An examinee may have taken the Civil Service Examination on multiple occasions. To accurately identify your specific record and return the correct examinee number, the system requires you to specify which particular examination (title and date) you are looking up. This prevents cross-examination confusion where two sittings may have overlapping personal information.
                </template>
                <template v-else-if="item.id === 'missing'">
                    <p>A "No Record Found" result may be caused by any of the following:</p>
                    <ul class="my-3 list-disc space-y-1 pl-5">
                        <li>You selected the wrong Exam Title or Date of Conduct.</li>
                        <li>Your name was spelled differently during registration (e.g., a nickname instead of legal name, or missing middle name).</li>
                        <li>Your Date of Birth was entered incorrectly.</li>
                        <li>Your examination records may not yet have been uploaded to the system.</li>
                    </ul>
                    <p>Please verify all your details carefully and try again. If the problem persists, contact the CSC RO VIII office directly.</p>
                </template>
                <template v-else-if="item.id === 'safe'">
                    Yes. The Examinee Number Lookup portal is built with security best practices. Your submitted information is transmitted over an encrypted connection and is used solely for the purpose of identifying your exam record. No personal data is stored, shared, or logged beyond what is necessary for the lookup operation. The portal complies with applicable data privacy regulations.
                </template>
                <template v-else-if="item.id === 'suffix'">
                    Enter your name exactly as it appears on your official civil service examination application form. If your name includes a suffix such as "Jr." or "III", include it in the Last Name field if that is how it was registered, or leave it out if it was not part of your official registration. The system performs a case-insensitive match, so capitalization does not matter.
                </template>
                <template v-else-if="item.id === 'middle'">
                    If you do not have a middle name, enter <strong>N/A</strong> in the Middle Name field &mdash; but only if that is exactly how it was recorded in your examination application. If your application left it blank or used a different placeholder, contact the CSC RO VIII office to verify the exact format stored in the system.
                </template>
                <template v-else>
                    The lookup is near-instant. Results are typically returned within 1&ndash;2 seconds. If the portal appears to be loading for an extended period, please check your internet connection and try again. The system is available 24 hours a day, 7 days a week.
                </template>
            </div>
        </div>
    </div>
</template>