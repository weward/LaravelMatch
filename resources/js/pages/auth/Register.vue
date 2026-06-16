<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import InputProfileImage from '@/components/InputProfileImage.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import Select from '@/components/Select.vue';
import StepDot from '@/components/StepDot.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import Card from '@/components/ui/card/Card.vue';
import CardContent from '@/components/ui/card/CardContent.vue';
import CardDescription from '@/components/ui/card/CardDescription.vue';
import CardHeader from '@/components/ui/card/CardHeader.vue';
import CardTitle from '@/components/ui/card/CardTitle.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import { ageOptions } from '@/lib/options';
import { extractFromObject } from '@/lib/utils';
import { registrationFormFields, validateRegistrationForm } from '@/lib/validations';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Create an account',
        description: 'Enter your details below to create your account',
    },
});

const isDone = ref(false);
const wizardSteps = ref([1, 2, 3]);
const currentStep = ref(1);
const form = ref({
    name: '',
    email: '',
    age: '',
    bio: '',
    password: '',
    confirm_password: '',
    profile_image: '',
});
const errorMessage = ref('');

const cardDetails = computed(() => {
    let title = '';
    let description = '';

    if (isDone.value) {
        return { title: 'Welcome to LaravelMatch' };
    }

    switch (currentStep.value) {
        case 1:
            title = 'About you';
            description = 'Step 1 of 3 — the basics.';
            break;
        case 2:
            title = 'Add a photo';
            description = 'Step 2 of 3 — your profile picture.';
            break;
        case 3:
            title = 'Create your account';
            description = 'Step 3 of 3 — your account.';
            break;
        default:
            title = '';
            description = '';
    }

    const details = {
        title,
        description,
    };

    return details;
});

const handleErrors = (errors: any) => {
    // Activate the step in the wizard
    const fields = registrationFormFields();

    const hasErrorStep1 = Object.keys(errors).some((key) => fields.step1.includes(key));
    const hasErrorStep2 = Object.keys(errors).some((key) => fields.step2.includes(key));
    const hasErrorStep3 = Object.keys(errors).some((key) => fields.step3.includes(key));

    let step = 1;

    switch (true) {
        case hasErrorStep1:
            step = 1;
            break;
        case hasErrorStep2:
            step = 2;
            break;
        case hasErrorStep3:
            step = 3;
            break;
        default:
            step = currentStep.value;
    }

    currentStep.value = step;
};

const validateForm = (formFieldKeysArr) => {
    const fields = extractFromObject(form.value, formFieldKeysArr);
    const errorMsg = validateRegistrationForm(fields);

    errorMessage.value = errorMsg;

    return errorMsg;
};

const setStep = async (stepNumber: number) => {
    const formFields = registrationFormFields();
    const formStepKey = `step${currentStep.value}`;
    const hasFormValidationError = await validateForm(formFields[formStepKey]);

    if (hasFormValidationError) {
        return;
    }

    currentStep.value = stepNumber;
};
</script>

<template>
    <Head title="Register" />
    <main class="flex max-w-md items-center">
        <Card class="w-full">
            <CardHeader>
                <div class="mb-3 flex w-full items-center justify-between gap-2">
                    <div
                        v-for="wizardStep in wizardSteps"
                        :key="`step-${wizardStep}`"
                        :class="[
                            'flex shrink-0 grow-0 items-center gap-2',
                            { 'basis-2/5': wizardStep != wizardSteps.length },
                        ]"
                    >
                        <StepDot
                            :stepNumber="wizardStep"
                            :active="currentStep >= wizardStep"
                            :done="currentStep > wizardStep || isDone"
                        />
                        <div
                            v-if="wizardStep != wizardSteps.length"
                            class="h-px flex-1 bg-border"
                        />
                    </div>
                </div>
                <CardTitle class="text-center font-display text-3xl">
                    {{ cardDetails.title }}
                </CardTitle>
                <CardDescription class="text-center">
                    {{ cardDetails.description }}
                </CardDescription>
            </CardHeader>
            <CardContent>
                <Form
                    v-bind="store.form()"
                    :reset-on-success="['password', 'password_confirmation']"
                    v-slot="{ errors, processing }"
                    @error="(errors) => handleErrors(errors)"
                    class="flex flex-col gap-4"
                >
                    <div v-if="errorMessage" class="text-center text-sm text-red-600">
                        {{ errorMessage }}
                    </div>

                    <div class="grid gap-4">
                        <div v-show="currentStep === 1" class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="age" :required="true">Age</Label>
                                <Select
                                    name="age"
                                    :options="ageOptions()"
                                    class="w-full"
                                    v-model="form.age"
                                />
                                <InputError :message="errors.age" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="age">Bio</Label>
                                <Textarea
                                    id="bio"
                                    class="mt-1 block w-full"
                                    name="bio"
                                    :default-value="form.bio"
                                    autocomplete="bio"
                                    placeholder="Something about you..."
                                />
                                <InputError :message="errors.bio" />
                            </div>
                        </div>

                        <div v-show="currentStep === 2" class="grid gap-4">
                            <InputProfileImage />
                            <div class="w-full text-center">
                                <InputError :message="errors.profile_image" />
                            </div>
                        </div>

                        <div v-show="currentStep === 3" class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="name" :required="true">Name</Label>
                                <Input
                                    id="name"
                                    type="text"
                                    required
                                    autofocus
                                    :tabindex="1"
                                    autocomplete="name"
                                    name="name"
                                    placeholder="Full name"
                                    v-model="form.name"
                                />
                                <InputError :message="errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="email" :required="true">Email address</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    :tabindex="2"
                                    autocomplete="email"
                                    name="email"
                                    placeholder="email@example.com"
                                    v-model="form.email"
                                />
                                <InputError :message="errors.email" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password" :required="true">Password</Label>
                                <PasswordInput
                                    id="password"
                                    required
                                    :tabindex="3"
                                    autocomplete="new-password"
                                    name="password"
                                    placeholder="Password"
                                    :passwordrules="passwordRules"
                                    v-model="form.password"
                                />
                                <InputError :message="errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation" :required="true"
                                    >Confirm password</Label
                                >
                                <PasswordInput
                                    id="password_confirmation"
                                    required
                                    :tabindex="4"
                                    autocomplete="new-password"
                                    name="password_confirmation"
                                    placeholder="Confirm password"
                                    :passwordrules="passwordRules"
                                    v-model="form.confirm_password"
                                />
                                <InputError :message="errors.password_confirmation" />
                            </div>
                        </div>

                        <div class="w-full">
                            <div
                                :class="[
                                    'flex gap-2',
                                    { 'flex-col': currentStep == wizardSteps.length },
                                ]"
                            >
                                <Button
                                    v-if="currentStep == wizardSteps.length"
                                    type="submit"
                                    class="w-full cursor-pointer"
                                    tabindex="5"
                                    :disabled="processing"
                                    data-test="register-user-button"
                                >
                                    <Spinner v-if="processing" />
                                    Create account
                                </Button>

                                <Button
                                    v-if="currentStep > 1"
                                    type="button"
                                    :variant="
                                        currentStep === wizardSteps.length ? 'link' : 'outline'
                                    "
                                    :class="[
                                        'cursor-pointer',
                                        {
                                            'flex-1': currentStep !== wizardSteps.length,
                                            'w-full text-center text-muted-foreground':
                                                currentStep === wizardSteps.length,
                                        },
                                    ]"
                                    @click="() => setStep(currentStep - 1)"
                                >
                                    Back
                                </Button>

                                <Button
                                    v-if="currentStep < 3"
                                    type="button"
                                    class="flex-1 cursor-pointer"
                                    @click="() => setStep(currentStep + 1)"
                                >
                                    Continue
                                </Button>
                            </div>
                        </div>
                    </div>

                    <div class="text-center text-sm text-muted-foreground">
                        Already have an account?
                        <TextLink
                            :href="login()"
                            class="font-semibold text-primary underline underline-offset-4"
                            :tabindex="6"
                        >
                            Log in
                        </TextLink>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </main>
</template>
