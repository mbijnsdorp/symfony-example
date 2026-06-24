<script>
import { reactive } from 'vue';
const config = window.bugReportConfig ?? {};

export default {
    setup() {
        const state = reactive({
            description: '',
            isSubmitting: false,
            errorMessage: '',
            successMessage: '',
            reference: '',
        });

        const submit = async () => {
            state.errorMessage = '';
            state.successMessage = '';
            state.reference = '';

            if (!state.description.trim()) {
                state.errorMessage = 'Please describe what happened before sending the report.';
                return;
            }

            state.isSubmitting = true;

            try {
                const response = await fetch(config.apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({
                        userId: config.mockUser.id,
                        context: config.mockContext,
                        description: state.description.trim(),
                    }),
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.detail ?? payload.title ?? 'The API rejected the bug report.');
                }

                state.successMessage = payload.message;
                state.reference = payload.reference;
                state.description = '';
            } catch (error) {
                state.errorMessage = error instanceof Error ? error.message : 'The bug report could not be sent.';
            } finally {
                state.isSubmitting = false;
            }
        };

        return {
            config,
            state,
            submit,
        };
    },
};
</script>

<template>
    <main class="bug-report-shell">
        <section class="bug-report-card">
            <header class="bug-report-hero">
                <span class="bug-report-kicker">In-game Support</span>
                <h1 class="bug-report-title">Report a bug</h1>
                <p class="bug-report-copy">
                    This sample page mocks a logged-in player and sends their user id, current game context,
                    and free-form description.
                </p>
            </header>

            <div class="bug-report-body">
                <div class="bug-report-grid">
                    <article class="bug-report-pill">
                        <span class="bug-report-pill-label">Mock user</span>
                        <strong class="bug-report-pill-value">{{ config.mockUser.displayName }} (#{{ config.mockUser.id }})</strong>
                    </article>
                    <article class="bug-report-pill">
                        <span class="bug-report-pill-label">Zone</span>
                        <strong class="bug-report-pill-value">{{ config.mockContext.zone }}</strong>
                    </article>
                    <article class="bug-report-pill">
                        <span class="bug-report-pill-label">Area</span>
                        <strong class="bug-report-pill-value">{{ config.mockContext.area }} / {{ config.mockContext.server }}</strong>
                    </article>
                </div>

                <form class="bug-report-form" @submit.prevent="submit">
                    <label class="bug-report-label" for="description">
                        What happened?
                        <textarea
                            id="description"
                            v-model="state.description"
                            class="bug-report-textarea"
                            placeholder="Describe what you were doing, what you expected, and what actually happened."
                        ></textarea>
                    </label>

                    <p v-if="state.successMessage" class="bug-report-feedback is-success">
                        {{ state.successMessage }}. <span v-if="state.reference">Reference: #{{ state.reference }}</span>
                    </p>
                    <p v-if="state.errorMessage" class="bug-report-feedback is-error">
                        {{ state.errorMessage }}
                    </p>

                    <div class="bug-report-actions">
                        <button class="bug-report-button" type="submit" :disabled="state.isSubmitting">
                            {{ state.isSubmitting ? 'Sending...' : 'Send bug report' }}
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</template>

<style>
:root {
    color-scheme: light;
    --page-bg: linear-gradient(180deg, #f7efe3 0%, #efe2d0 100%);
    --panel-bg: rgba(255, 251, 245, 0.92);
    --panel-border: rgba(92, 59, 30, 0.16);
    --text-strong: #2e2016;
    --text-muted: #705543;
    --accent: #c45b2d;
    --accent-dark: #7f3312;
    --success-bg: #f2faef;
    --success-text: #245c21;
    --error-bg: #fff1ee;
    --error-text: #8b2f1f;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: "Avenir Next", "Segoe UI", sans-serif;
    background: var(--page-bg);
    color: var(--text-strong);
}

#bug-report-app {
    min-height: 100vh;
}

.bug-report-shell {
    width: min(100%, 760px);
    margin: 0 auto;
    padding: 48px 20px 72px;
}

.bug-report-card {
    background: var(--panel-bg);
    border: 1px solid var(--panel-border);
    border-radius: 24px;
    box-shadow: 0 26px 60px rgba(82, 48, 17, 0.12);
    overflow: hidden;
}

.bug-report-hero {
    padding: 28px 28px 20px;
    background:
        radial-gradient(circle at top right, rgba(196, 91, 45, 0.24), transparent 34%),
        linear-gradient(135deg, rgba(255, 255, 255, 0.58), rgba(255, 244, 230, 0.85));
}

.bug-report-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--accent-dark);
}

.bug-report-title {
    margin: 14px 0 10px;
    font-size: clamp(2rem, 5vw, 3.4rem);
    line-height: 0.96;
}

.bug-report-copy {
    margin: 0;
    max-width: 44rem;
    color: var(--text-muted);
    font-size: 1rem;
    line-height: 1.6;
}

.bug-report-body {
    padding: 28px;
}

.bug-report-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.bug-report-pill {
    padding: 14px 16px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.72);
    border: 1px solid rgba(92, 59, 30, 0.1);
}

.bug-report-pill-label {
    display: block;
    margin-bottom: 6px;
    color: var(--text-muted);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.bug-report-pill-value {
    font-weight: 700;
}

.bug-report-form {
    display: grid;
    gap: 16px;
}

.bug-report-label {
    display: grid;
    gap: 8px;
    font-weight: 600;
}

.bug-report-textarea {
    width: 100%;
    min-height: 180px;
    resize: vertical;
    padding: 16px 18px;
    border: 1px solid rgba(92, 59, 30, 0.18);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.9);
    color: var(--text-strong);
    font: inherit;
    line-height: 1.5;
}

.bug-report-textarea:focus {
    outline: 2px solid rgba(196, 91, 45, 0.28);
    border-color: rgba(196, 91, 45, 0.55);
}

.bug-report-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.bug-report-button {
    border: 0;
    border-radius: 999px;
    padding: 14px 22px;
    background: linear-gradient(135deg, var(--accent), #da7f42);
    color: #fff7f0;
    font: inherit;
    font-weight: 700;
    cursor: pointer;
}

.bug-report-button:disabled {
    cursor: wait;
    opacity: 0.72;
}

.bug-report-hint {
    color: var(--text-muted);
    font-size: 0.95rem;
}

.bug-report-feedback {
    padding: 14px 16px;
    border-radius: 14px;
    font-weight: 600;
}

.bug-report-feedback.is-success {
    background: var(--success-bg);
    color: var(--success-text);
}

.bug-report-feedback.is-error {
    background: var(--error-bg);
    color: var(--error-text);
}

@media (max-width: 700px) {
    .bug-report-shell {
        padding: 20px 14px 32px;
    }

    .bug-report-hero,
    .bug-report-body {
        padding: 20px;
    }

    .bug-report-grid {
        grid-template-columns: 1fr;
    }

    .bug-report-actions {
        align-items: stretch;
    }

    .bug-report-button {
        width: 100%;
    }
}
</style>
