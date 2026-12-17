export default function pptxPreview(url) {
    let observer;
    let controller;
    let viewer;
    let disposed = false;

    return {
        loading: true,
        error: false,

        init() {
            const loadWhenVisible = () => {
                observer?.disconnect();
                observer = null;
                this.load();
            };

            if (!('IntersectionObserver' in window)) {
                loadWhenVisible();
                return;
            }

            observer = new IntersectionObserver((entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    loadWhenVisible();
                }
            }, { rootMargin: '200px' });
            observer.observe(this.$el);
        },

        async load() {
            controller = new AbortController();

            try {
                const response = await fetch(url, { signal: controller.signal });
                if (!response.ok) {
                    throw new Error(`Preview request failed with status ${response.status}.`);
                }

                const buffer = await response.arrayBuffer();
                if (disposed) return;

                const { PptxViewer, RECOMMENDED_ZIP_LIMITS } = await import('@aiden0z/pptx-renderer');
                if (disposed) return;

                const loadedViewer = await PptxViewer.open(buffer, this.$refs.slides, {
                    externalMedia: 'block',
                    zipLimits: RECOMMENDED_ZIP_LIMITS,
                    lazyMedia: true,
                    lazySlides: true,
                    scrollContainer: this.$refs.viewport,
                    renderMode: 'list',
                    listOptions: { windowed: true, batchSize: 4, initialSlides: 2, showSlideLabels: true },
                    signal: controller.signal,
                });

                if (disposed || controller.signal.aborted) {
                    loadedViewer.destroy();
                    return;
                }

                viewer = loadedViewer;
                this.loading = false;
            } catch (error) {
                if (disposed || controller.signal.aborted) return;
                console.error('Unable to render PowerPoint preview.', error);
                this.loading = false;
                this.error = true;
            }
        },

        destroy() {
            disposed = true;
            observer?.disconnect();
            controller?.abort();
            viewer?.destroy();
        },
    };
}
