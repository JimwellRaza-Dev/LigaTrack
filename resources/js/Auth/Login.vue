<template>
  <div class="login-page">
    <main class="login-card">
      <h1>Log in to LigaTrack</h1>
      <p class="lead">Enter your email and password to continue.</p>

      <form @submit.prevent="login">
        <div class="field">
          <label for="email">Email</label>
          <input
            id="email"
            type="email"
            autocomplete="email"
            required
            placeholder="example@gmail.com"
            v-model="email"
          />
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="password-wrap">
            <input
              id="password"
              :type="showPassword ? 'text' : 'password'"
              autocomplete="current-password"
              required
              placeholder="Enter your password"
              v-model="password"
            />
            <button
              type="button"
              class="toggle"
              :aria-label="showPassword ? 'Hide password' : 'Show password'"
              @mousedown.prevent
              @click="showPassword = !showPassword"
            >
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                <circle cx="12" cy="12" r="3" />
                <path v-if="showPassword" d="M4 4l16 16" />
              </svg>
            </button>
          </div>
        </div>

        <div class="row">
          <label class="check">
            <input type="checkbox" v-model="remember" />
            Keep me logged in
          </label>
          <a href="/forgot-password">Forgot password?</a>
        </div>

        <p v-if="error" class="error" role="alert">{{ error }}</p>

        <button class="submit" type="submit" :disabled="loading">
          <span v-if="loading" class="spinner" aria-hidden="true"></span>
          <span>{{ loading ? 'Logging in...' : 'Log in' }}</span>
        </button>
      </form>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const email = ref('');
const password = ref('');
const showPassword = ref(false);
const remember = ref(false);
const loading = ref(false);
const error = ref('');

async function login() {
  if (loading.value) return;
  loading.value = true;
  error.value = '';

  try {
    const csrfToken = document
      .querySelector('meta[name="csrf-token"]')
      ?.getAttribute('content');

    const response = await fetch('/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        email: email.value,
        password: password.value,
        remember: remember.value
      })
    });

    const data = await response.json();

    if (data.success) {
      window.location.href = data.url || '/';
      return; 
    }

    error.value = data.message || 'Incorrect email or password.';
  } catch (err) {
    console.error(err);
    error.value = 'Something went wrong. Please try again.';
  }

  loading.value = false;
}
</script>

<style scoped>
*, *::before, *::after { box-sizing: border-box; }
.login-page {
  min-height: 100vh;
  display: grid;
  place-items: center;
  padding: 16px;
  background: var(--bg);
  color: var(--text);
  font-family: "Segoe UI", system-ui, -apple-system, Helvetica, Arial, sans-serif;
  line-height: 1.5;
}
.login-card {
  width: 100%;
  max-width: 400px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 32px 28px;
  box-shadow: 0 10px 30px rgb(0 0 0 / .08);
}
h1 { margin: 0 0 4px; font-size: 1.5rem; }
.lead { margin: 0 0 24px; color: var(--text-muted); font-size: .95rem; }
.field { margin-bottom: 16px; }
label { display: block; font-size: .9rem; font-weight: 600; margin-bottom: 6px; }
input[type="email"],
input[type="password"],
input[type="text"] {
  width: 100%;
  min-height: 44px;
  font: inherit;
  font-size: 1rem;
  color: var(--text);
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 10px 12px;
}
input::placeholder { color: var(--text-muted); }
.password-wrap { position: relative; }
.password-wrap input { padding-right: 48px; }
/* hide Edge's built-in eye and clear buttons so only ours shows */
.password-wrap input::-ms-reveal,
.password-wrap input::-ms-clear { display: none; }
.toggle {
  position: absolute; top: 0; right: 0; bottom: 0; width: 44px;
  display: grid; place-items: center;
  padding: 0; border: 0; border-radius: 8px;
  background: transparent; color: var(--text-muted); cursor: pointer;
}
.toggle:hover { color: var(--primary); }
.toggle svg { width: 20px; height: 20px; }
.row {
  display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
  gap: 12px; margin: 4px 0 20px; font-size: .9rem;
}
.check { display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 400; margin: 0; }
.check input { accent-color: var(--primary); width: 16px; height: 16px; margin: 0; }
a { color: var(--primary); text-decoration: none; font-weight: 600; }
a:hover { text-decoration: underline; }

.error {
  margin: 0 0 12px;
  font-size: .9rem;
  color: #c0392b;
}

.submit {
  width: 100%;
  font: inherit;
  font-weight: 600;
  background: var(--primary);
  color: var(--on-primary);
  border: 0;
  border-radius: 8px;
  min-height: 44px;
  padding: 11px 14px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  transition: background .2s ease, opacity .2s ease;
}
.submit:hover:not(:disabled) { background: var(--primary-hover); }
.submit:disabled { opacity: .85; cursor: not-allowed; }

.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid currentColor;
  border-right-color: transparent;
  border-radius: 50%;
  animation: spin .7s linear infinite;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
@media (prefers-reduced-motion: reduce) {
  .spinner { animation-duration: 1.6s; }
}

input:focus-visible, button:focus-visible, a:focus-visible {
  outline: 2px solid var(--primary); outline-offset: 2px;
}
</style>