/**
 * assets/js/animations.js
 * ---------------------------------------------------------
 * Full-screen HTML5 Canvas Weather Background Animations:
 * - Clear: Glowing sun + rotating sunbeams + floating light motes
 * - Clouds: Soft drifting multi-layer clouds
 * - Rain: Slanted falling raindrops
 * - Thunderstorm: Heavy rain + periodic lightning flashes
 * - Snow: Gently swaying snowflakes
 * - Night: Twinkling starfield + glowing moon
 */

const WeatherBackground = (() => {
    const canvas = document.getElementById('weather-bg-canvas');
    const ctx = canvas.getContext('2d');

    let width = 0;
    let height = 0;
    let currentType = 'Clouds';
    let particles = [];
    let clouds = [];
    let lightningAlpha = 0;
    let frameCount = 0;

    function resize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        initParticles();
    }

    function initParticles() {
        particles = [];
        clouds = [];

        if (currentType === 'Night') {
            for (let i = 0; i < 110; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * (height * 0.8),
                    r: 0.8 + Math.random() * 2.1,
                    phase: Math.random() * Math.PI * 2,
                    speed: 0.02 + Math.random() * 0.04
                });
            }
        } else if (currentType === 'Rain' || currentType === 'Thunderstorm') {
            const count = currentType === 'Thunderstorm' ? 170 : 110;
            for (let i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    len: 12 + Math.random() * 16,
                    speed: 9 + Math.random() * 7,
                    drift: -1.8,
                    opacity: 0.25 + Math.random() * 0.4
                });
            }
        } else if (currentType === 'Snow') {
            for (let i = 0; i < 95; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: 2 + Math.random() * 4,
                    speed: 0.8 + Math.random() * 1.6,
                    angle: Math.random() * Math.PI * 2,
                    opacity: 0.45 + Math.random() * 0.5
                });
            }
        } else if (currentType === 'Clear') {
            for (let i = 0; i < 38; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: 1.5 + Math.random() * 3.5,
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: -0.2 - Math.random() * 0.4,
                    opacity: 0.18 + Math.random() * 0.35
                });
            }
        }

        if (currentType === 'Clouds' || currentType === 'Rain' || currentType === 'Thunderstorm') {
            const cloudCount = currentType === 'Clouds' ? 8 : 5;
            for (let i = 0; i < cloudCount; i++) {
                clouds.push({
                    x: Math.random() * width,
                    y: 35 + Math.random() * (height * 0.45),
                    scale: 0.7 + Math.random() * 0.9,
                    speed: 0.25 + Math.random() * 0.45,
                    opacity: currentType === 'Clouds' ? 0.24 : 0.14
                });
            }
        }
    }

    function drawCloud(cloud) {
        ctx.save();
        ctx.translate(cloud.x, cloud.y);
        ctx.scale(cloud.scale, cloud.scale);
        ctx.fillStyle = `rgba(255, 255, 255, ${cloud.opacity})`;

        ctx.beginPath();
        ctx.arc(0, 0, 38, 0, Math.PI * 2);
        ctx.arc(34, -12, 46, 0, Math.PI * 2);
        ctx.arc(76, -4, 38, 0, Math.PI * 2);
        ctx.arc(42, 16, 36, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    function drawSun() {
        const sunX = width * 0.85;
        const sunY = height * 0.16;

        ctx.save();
        ctx.translate(sunX, sunY);
        ctx.rotate(frameCount * 0.0025);
        for (let i = 0; i < 12; i++) {
            ctx.rotate((Math.PI * 2) / 12);
            ctx.fillStyle = 'rgba(255, 235, 130, 0.11)';
            ctx.beginPath();
            ctx.moveTo(-10, 0);
            ctx.lineTo(10, 0);
            ctx.lineTo(34, 170);
            ctx.lineTo(-34, 170);
            ctx.closePath();
            ctx.fill();
        }
        ctx.restore();

        const grad = ctx.createRadialGradient(sunX, sunY, 10, sunX, sunY, 120);
        grad.addColorStop(0, 'rgba(255, 245, 160, 0.9)');
        grad.addColorStop(0.4, 'rgba(255, 215, 90, 0.45)');
        grad.addColorStop(1, 'rgba(255, 215, 90, 0)');
        ctx.fillStyle = grad;
        ctx.beginPath();
        ctx.arc(sunX, sunY, 120, 0, Math.PI * 2);
        ctx.fill();
    }

    function drawMoonAndStars() {
        particles.forEach((s) => {
            s.phase += s.speed;
            const alpha = 0.25 + 0.7 * Math.abs(Math.sin(s.phase));
            ctx.fillStyle = `rgba(255, 255, 255, ${alpha})`;
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fill();
        });

        const moonX = width * 0.84;
        const moonY = height * 0.16;
        const glow = ctx.createRadialGradient(moonX, moonY, 12, moonX, moonY, 90);
        glow.addColorStop(0, 'rgba(226, 236, 255, 0.45)');
        glow.addColorStop(1, 'rgba(226, 236, 255, 0)');
        ctx.fillStyle = glow;
        ctx.beginPath();
        ctx.arc(moonX, moonY, 90, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#f1f5ff';
        ctx.beginPath();
        ctx.arc(moonX, moonY, 28, 0, Math.PI * 2);
        ctx.fill();
    }

    function animate() {
        frameCount++;
        ctx.clearRect(0, 0, width, height);

        if (currentType === 'Night') {
            drawMoonAndStars();
        } else if (currentType === 'Clear') {
            drawSun();
            particles.forEach((p) => {
                p.x += p.vx;
                p.y += p.vy;
                if (p.y < -10) p.y = height + 10;
                if (p.x < -10) p.x = width + 10;
                if (p.x > width + 10) p.x = -10;

                ctx.fillStyle = `rgba(255, 255, 255, ${p.opacity})`;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();
            });
        }

        if (clouds.length > 0) {
            clouds.forEach((c) => {
                c.x += c.speed;
                if (c.x > width + 160) c.x = -160;
                drawCloud(c);
            });
        }

        if (currentType === 'Rain' || currentType === 'Thunderstorm') {
            ctx.lineWidth = 1.6;
            particles.forEach((p) => {
                p.x += p.drift;
                p.y += p.speed;
                if (p.y > height) {
                    p.y = -20;
                    p.x = Math.random() * (width + 60);
                }
                ctx.strokeStyle = `rgba(200, 232, 255, ${p.opacity})`;
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                ctx.lineTo(p.x + p.drift * 1.4, p.y + p.len);
                ctx.stroke();
            });

            if (currentType === 'Thunderstorm') {
                if (Math.random() < 0.008) lightningAlpha = 0.55;
                if (lightningAlpha > 0.01) {
                    ctx.fillStyle = `rgba(255, 255, 255, ${lightningAlpha})`;
                    ctx.fillRect(0, 0, width, height);
                    lightningAlpha *= 0.86;
                }
            }
        }

        if (currentType === 'Snow') {
            particles.forEach((p) => {
                p.angle += 0.02;
                p.y += p.speed;
                p.x += Math.sin(p.angle) * 0.7;
                if (p.y > height + 10) {
                    p.y = -10;
                    p.x = Math.random() * width;
                }
                ctx.fillStyle = `rgba(255, 255, 255, ${p.opacity})`;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();
            });
        }

        requestAnimationFrame(animate);
    }

    function setWeatherType(condition, isNight = false) {
        const text = (condition || '').toLowerCase();
        let next = 'Clouds';
        if (text === 'night' || isNight) next = 'Night';
        else if (text.includes('thunder') || text.includes('storm')) next = 'Thunderstorm';
        else if (text.includes('rain') || text.includes('drizzle')) next = 'Rain';
        else if (text.includes('snow')) next = 'Snow';
        else if (text.includes('clear') || text.includes('sun')) next = 'Clear';

        document.body.className = 'theme-' + next.toLowerCase();

        if (next !== currentType) {
            currentType = next;
            initParticles();
        }
    }

    window.addEventListener('resize', resize);
    resize();
    animate();

    return { setWeatherType };
})();
