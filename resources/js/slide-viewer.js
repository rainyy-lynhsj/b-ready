export default function slideViewer(url) {
    let loadingTask;
    let pdf;
    let renderTask;
    let resizeObserver;
    let scheduledRender = 0;
    let renderVersion = 0;
    let disposed = false;

    return {
        page: 1,
        pageCount: 0,
        loading: true,
        error: false,

        async init() {
            try {
                const [{ getDocument, GlobalWorkerOptions }, { default: workerUrl }] = await Promise.all([
                    import('pdfjs-dist'),
                    import('pdfjs-dist/build/pdf.worker.min.mjs?url'),
                ]);
                if (disposed) return;

                GlobalWorkerOptions.workerSrc = workerUrl;
                loadingTask = getDocument({ url, isEvalSupported: false });
                pdf = await loadingTask.promise;
                if (disposed) return;

                this.pageCount = pdf.numPages;
                resizeObserver = new ResizeObserver(() => this.scheduleRender());
                resizeObserver.observe(this.$refs.stage);
                this.scheduleRender();
            } catch {
                if (disposed) return;
                this.loading = false;
                this.error = true;
            }
        },

        scheduleRender() {
            cancelAnimationFrame(scheduledRender);
            scheduledRender = requestAnimationFrame(() => this.renderPage());
        },

        async renderPage() {
            const version = ++renderVersion;
            if (renderTask) {
                renderTask.cancel();
                await renderTask.promise.catch(() => {});
            }
            if (disposed || version !== renderVersion) return;

            const stage = this.$refs.stage;
            if (!stage.clientWidth || !stage.clientHeight) return;

            try {
                const page = await pdf.getPage(this.page);
                if (disposed || version !== renderVersion) return;

                const base = page.getViewport({ scale: 1 });
                const scale = Math.min(stage.clientWidth / base.width, stage.clientHeight / base.height);
                const viewport = page.getViewport({ scale });
                const canvas = this.$refs.slide;
                const deviceScale = Math.min(window.devicePixelRatio || 1, 2);
                canvas.width = Math.ceil(viewport.width * deviceScale);
                canvas.height = Math.ceil(viewport.height * deviceScale);
                canvas.style.width = `${Math.floor(viewport.width)}px`;
                canvas.style.height = `${Math.floor(viewport.height)}px`;

                renderTask = page.render({
                    canvasContext: canvas.getContext('2d'),
                    viewport,
                    transform: [deviceScale, 0, 0, deviceScale, 0, 0],
                });
                await renderTask.promise;
                if (version !== renderVersion) return;
                this.loading = false;
                this.error = false;
            } catch (error) {
                if (disposed || version !== renderVersion || error.name === 'RenderingCancelledException') return;
                this.loading = false;
                this.error = true;
            } finally {
                if (version === renderVersion) renderTask = null;
            }
        },

        move(offset) {
            const page = this.page + offset;
            if (page < 1 || page > this.pageCount) return;
            this.page = page;
            this.loading = true;
            this.scheduleRender();
        },

        destroy() {
            disposed = true;
            cancelAnimationFrame(scheduledRender);
            resizeObserver?.disconnect();
            renderTask?.cancel();
            loadingTask?.destroy().catch(() => {});
        },
    };
}
