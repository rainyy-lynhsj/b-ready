

import Alpine from 'alpinejs';
import pptxPreview from './pptx-preview';
import slideViewer from './slide-viewer';

window.Alpine = Alpine;
Alpine.data('pptxPreview', pptxPreview);
Alpine.data('slideViewer', slideViewer);

Alpine.start();

const autoGrowTextareas = (root = document) => {
    root.querySelectorAll('textarea').forEach((textarea) => {
        textarea.style.overflow = 'hidden';
        textarea.style.resize = 'none';
        textarea.setAttribute('draggable', 'false');
        requestAnimationFrame(() => {
            textarea.style.height = 'auto';
            textarea.style.height = `${textarea.scrollHeight}px`;
        });

        if (!textarea.dataset.autoGrowBound) {
            textarea.dataset.autoGrowBound = 'true';
            textarea.addEventListener('input', () => {
                textarea.style.height = 'auto';
                textarea.style.height = `${textarea.scrollHeight}px`;
            });
        }
    });
};

document.addEventListener('DOMContentLoaded', autoGrowTextareas);
window.addEventListener('load', autoGrowTextareas);

const textareaObserver = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
            if (!(node instanceof HTMLElement)) {
                return;
            }

            if (node.matches('textarea')) {
                autoGrowTextareas(node.parentElement);
            } else {
                autoGrowTextareas(node);
            }
        });

        if (mutation.type === 'attributes'
            && mutation.attributeName === 'value'
            && mutation.target instanceof HTMLTextAreaElement) {
            mutation.target.style.height = 'auto';
            mutation.target.style.height = `${mutation.target.scrollHeight}px`;
        }
    });
});

textareaObserver.observe(document.documentElement, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: ['value'],
});
