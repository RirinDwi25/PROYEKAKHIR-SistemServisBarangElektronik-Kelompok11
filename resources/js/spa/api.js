import { requestJson, errorMessage } from '../device-api.js';
export function api(path, options) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    return requestJson('/api/v1',path,csrf,options);
}
export function describeError(error) {
    if (error.status === 422) return Object.values(error.body?.errors || {}).flat().join(' · ') || error.message;
    return errorMessage(error);
}
