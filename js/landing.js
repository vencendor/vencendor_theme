document.querySelectorAll('.vencendor-particle-network').forEach((canvas) => {
    const context = canvas.getContext('2d');
    if (!context) {
        return;
    }

    const section = canvas.parentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const [lineColor, pointColor, pointerColor] = canvas.dataset.background === 'light'
        ? ['61, 108, 189', '#5686ccd9', '#245cb2']
        : ['130, 180, 255', '#aacdffbf', '#d2e4ff'];
    const points = Array.from({ length: Number(canvas.dataset.particles || 70) }, () => ({
        x: Math.random(),
        y: Math.random(),
        dx: (Math.random() - 0.5) * 0.0005,
        dy: (Math.random() - 0.5) * 0.0007
    }));

    let width = 0;
    let height = 0;
    let pointer = null;
    let visible = false;
    let frame = null;
    let previousTime = null;

    function draw() {
        context.clearRect(0, 0, width, height);
        const distanceLimit = Math.min(140, width * 0.28);
        const positions = points.map(({ x, y }) => ({ x: x * width, y: y * height }));
        if (pointer && !reducedMotion.matches) {
            positions.push(pointer);
        }

        for (const [index, point] of positions.entries()) {
            for (let nextIndex = index + 1; nextIndex < positions.length; nextIndex++) {
                const next = positions[nextIndex];
                const distance = Math.hypot(point.x - next.x, point.y - next.y);
                if (distance >= distanceLimit) {
                    continue;
                }

                const opacity = (next === pointer ? 0.65 : 0.32) * (1 - distance / distanceLimit);
                context.strokeStyle = `rgba(${lineColor}, ${opacity})`;
                context.beginPath();
                context.moveTo(point.x, point.y);
                context.lineTo(next.x, next.y);
                context.stroke();
            }

            context.fillStyle = point === pointer ? pointerColor : pointColor;
            context.beginPath();
            context.arc(point.x, point.y, point === pointer ? 2.4 : 1.7, 0, Math.PI * 2);
            context.fill();
        }
    }

    function animate(time) {
        const elapsed = previousTime === null ? 0 : Math.min(time - previousTime, 32) / (1000 / 60);
        previousTime = time;

        for (const point of points) {
            point.x += point.dx * elapsed;
            point.y += point.dy * elapsed;
            if (point.x < 0 || point.x > 1) {
                point.dx *= -1;
            }
            if (point.y < 0 || point.y > 1) {
                point.dy *= -1;
            }
        }

        draw();
        frame = requestAnimationFrame(animate);
    }

    function syncAnimation() {
        if (visible && !reducedMotion.matches) {
            frame ??= requestAnimationFrame(animate);
            return;
        }

        cancelAnimationFrame(frame);
        frame = null;
        previousTime = null;
        pointer = null;
        draw();
    }

    section.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch' || reducedMotion.matches) {
            return;
        }

        const bounds = canvas.getBoundingClientRect();
        pointer = { x: event.clientX - bounds.left, y: event.clientY - bounds.top };
    });

    section.addEventListener('pointerleave', () => {
        pointer = null;
    });

    new ResizeObserver(() => {
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        const scale = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(width * scale);
        canvas.height = Math.round(height * scale);
        context.setTransform(scale, 0, 0, scale, 0, 0);
        draw();
    }).observe(canvas);

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        syncAnimation();
    }).observe(section);

    reducedMotion.addEventListener('change', syncAnimation);
});
