
<template>
    <section
        class="w-full rounded-xl border border-border bg-surface p-5 md:p-6"
        aria-labelledby="create-account-title"
    >
        <header class="mb-5">
            <h2 id="create-account-title" class="text-lg font-semibold tracking-tight text-text">
                Create account
            </h2>
            <p class="mt-1 text-sm text-muted">Add a user who can sign in to the management.</p>
        </header>

        <form class="grid gap-5" novalidate @submit.prevent="createAccount">
            <div class="grid gap-5 md:grid-cols-2">

                <!-- Username -->
                <div class="flex min-w-0 flex-col gap-1.5">
                    <label for="create-account-username" class="text-sm font-medium text-text">
                        Username
                    </label>
                    <input
                        id="create-account-username"
                        v-model.trim="form.username"
                        type="text"
                        name="username"
                        autocomplete="username"
                        placeholder="username"
                        required
                        :aria-invalid="errors.username ? 'true' : null"
                        :aria-describedby="errors.username ? 'create-account-username-error' : null"
                        :class="[inputBase, errors.username ? inputError : inputIdle]"
                    />
                    <p
                        v-if="errors.username"
                        id="create-account-username-error"
                        class="text-xs text-error"
                    >
                        {{ errors.username }}
                    </p>
                </div>

                <!-- Email -->
                <div class="flex min-w-0 flex-col gap-1.5">
                    <label for="create-account-email" class="text-sm font-medium text-text">
                        Email
                    </label>
                    <input
                        id="create-account-email"
                        v-model.trim="form.email"
                        type="email"
                        name="email"
                        autocomplete="email"
                        placeholder="management@gmail.com"
                        required
                        :aria-invalid="errors.email ? 'true' : null"
                        :aria-describedby="errors.email ? 'create-account-email-error' : null"
                        :class="[inputBase, errors.email ? inputError : inputIdle]"
                    />
                    <p
                        v-if="errors.email"
                        id="create-account-email-error"
                        class="text-xs text-error"
                    >
                        {{ errors.email }}
                    </p>
                </div>

                <!-- Password -->
                <div class="flex min-w-0 flex-col gap-1.5">
                    <label for="create-account-password" class="text-sm font-medium text-text">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            id="create-account-password"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            autocomplete="new-password"
                            placeholder="At least 8 characters"
                            required
                            :aria-invalid="errors.password ? 'true' : null"
                            :aria-describedby="
                                errors.password
                                    ? 'create-account-password-error'
                                    : 'create-account-password-hint'
                            "
                            :class="[inputBase, 'pr-11', errors.password ? inputError : inputIdle]"
                        />
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-lg text-muted transition-colors hover:text-text focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary motion-reduce:transition-none"
                            :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            :aria-pressed="showPassword"
                            @click="showPassword = !showPassword"
                        >
                            <svg
                                v-if="!showPassword" 
                                viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" >
                                <path d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg
                                v-else 
                                viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" >
                                <path d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                    <p
                        v-if="errors.password"
                        id="create-account-password-error"
                        class="text-xs text-error"
                    >
                        {{ errors.password }}
                    </p>
                    <p v-else id="create-account-password-hint" class="text-xs text-muted">
                        Use 8 or more characters.
                    </p>
                </div>
            </div>

            <div class="flex md:justify-end">
                <button
                    type="submit"
                    :disabled="loading"
                    class="h-11 w-full rounded-lg bg-primary px-6 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none md:w-auto"
                >
                    {{ loading ? 'Creating…' : 'Create account' }}
                </button>
            </div>
        </form>
    </section>

    <Toast 
    :show="showToast"
    :message="message"
    :type="toastType"
    @close="showToast = false"
    />
</template>


<script setup>
import { reactive, ref } from 'vue';
import Toast from '../../Global/Toast.vue';

const errors = reactive({
    username: '',
    email: '',
    password: ''
});

const loading = ref(false);

const form = reactive({
    username: '',
    email: '',
    password: ''
});

const showPassword = ref(false);

const inputBase =
    'h-11 w-full rounded-lg border bg-bg px-3.5 text-sm text-text placeholder:text-muted transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary motion-reduce:transition-none';

const inputIdle = 'border-border hover:border-muted focus:border-primary';
const inputError = 'border-error';

const showToast = ref(false);
const message = ref('');
const toastType = ref('');

async function createAccount() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    loading.value = true;

    errors.username = '';
    errors.email = '';
    errors.password = '';

    try {
        const response = await fetch('/create_account', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                username: form.username,
                email: form.email,
                password: form.password
            })
        });

        const data = await response.json();

        if (!response.ok) {
            toastType.value = 'error';
            message.value = data.message || 'Failed to create account.';

            if (response.status === 422 && data.errors) {
                errors.username = data.errors.username?.[0] || '';
                errors.email = data.errors.email?.[0] || '';
                errors.password = data.errors.password?.[0] || '';
            }

            showToast.value = false;
            await Promise.resolve();
            showToast.value = true;

            return;
        }

        toastType.value = 'success';
        message.value = data.message || 'Account Created Successfully!';

        form.username = '';
        form.email = '';
        form.password = '';
        showPassword.value = false;

        showToast.value = false;
        await Promise.resolve();
        showToast.value = true;

    } catch (error) {
        console.error('Account creation failed:', error);

        toastType.value = 'error';
        message.value = 'Something went wrong. Please try again.';

        showToast.value = false;
        await Promise.resolve();
        showToast.value = true;

    } finally {
        loading.value = false;
    }
}
</script>

