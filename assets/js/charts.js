/**
 * assets/js/charts.js
 * ---------------------------------------------------------
 * Pure HTML5 Canvas 24-Hour Area Curve Chart (No Chart.js needed!)
 * Supports Temperature, Rain %, and Wind Speed with hover tooltips.
 */

const WeatherChart = (() => {
    const canvas = document.getElementById('hourly-chart');
    const tooltip = document.getElementById('chart-tooltip');
    const ctx = canvas.getContext('2d');

    let hourlyData = [];
    let activeMetric = 'temp';
    let unit = 'C';
    let selectedIndex = 0;
    let points = [];

    function toDisplayTemp(c) {
        return unit === 'F' ? Math.round((c * 9) / 5 + 32) : c;
    }

    function getMetricValue(item) {
        if (activeMetric === 'rain') return item.rain_chance;
        if (activeMetric === 'wind') return item.wind_kmh;
        return toDisplayTemp(item.temp_c);
    }

    function getMetricSuffix() {
        if (activeMetric === 'rain') return '%';
        if (activeMetric === 'wind') return ' km/h';
        return unit === 'F' ? '°F' : '°C';
    }

    function getColors() {
        if (activeMetric === 'rain') {
            return { stroke: '#4fc3f7', fillTop: 'rgba(79, 195, 247, 0.45)', fillBottom: 'rgba(79, 195, 247, 0.02)' };
        }
        if (activeMetric === 'wind') {
            return { stroke: '#80cbc4', fillTop: 'rgba(128, 203, 196, 0.45)', fillBottom: 'rgba(128, 203, 196, 0.02)' };
        }
        return { stroke: '#ffd166', fillTop: 'rgba(255, 209, 102, 0.48)', fillBottom: 'rgba(255, 209, 102, 0.02)' };
    }

    function draw() {
        if (!hourlyData.length) return;

        const rect = canvas.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const w = rect.width;
        const h = rect.height;
        const padLeft = 28;
        const padRight = 22;
        const padTop = 28;
        const padBottom = 32;

        ctx.clearRect(0, 0, w, h);

        const values = hourlyData.map(getMetricValue);
        let minVal = Math.min(...values);
        let maxVal = Math.max(...values);
        if (minVal === maxVal) {
            minVal -= 2;
            maxVal += 2;
        }
        if (activeMetric === 'rain') {
            minVal = 0;
            maxVal = Math.max(100, maxVal);
        }

        const plotW = w - padLeft - padRight;
        const plotH = h - padTop - padBottom;

        points = hourlyData.map((item, idx) => {
            const x = padLeft + (idx / (hourlyData.length - 1)) * plotW;
            const ratio = (getMetricValue(item) - minVal) / (maxVal - minVal);
            const y = padTop + plotH - ratio * plotH;
            return { x, y, item, value: getMetricValue(item) };
        });

        // Horizontal subtle grid lines
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.12)';
        ctx.lineWidth = 1;
        for (let g = 0; g <= 3; g++) {
            const gy = padTop + (g / 3) * plotH;
            ctx.beginPath();
            ctx.moveTo(padLeft, gy);
            ctx.lineTo(w - padRight, gy);
            ctx.stroke();
        }

        // Smooth curve path
        const colors = getColors();
        ctx.beginPath();
        points.forEach((pt, i) => {
            if (i === 0) {
                ctx.moveTo(pt.x, pt.y);
            } else {
                const prev = points[i - 1];
                const midX = (prev.x + pt.x) / 2;
                ctx.quadraticCurveTo(prev.x, prev.y, midX, (prev.y + pt.y) / 2);
                if (i === points.length - 1) {
                    ctx.lineTo(pt.x, pt.y);
                }
            }
        });

        // Fill gradient under curve
        const fillGrad = ctx.createLinearGradient(0, padTop, 0, h - padBottom);
        fillGrad.addColorStop(0, colors.fillTop);
        fillGrad.addColorStop(1, colors.fillBottom);

        ctx.save();
        ctx.lineTo(points[points.length - 1].x, h - padBottom);
        ctx.lineTo(points[0].x, h - padBottom);
        ctx.closePath();
        ctx.fillStyle = fillGrad;
        ctx.fill();
        ctx.restore();

        // Stroke curve
        ctx.strokeStyle = colors.stroke;
        ctx.lineWidth = 3;
        ctx.stroke();

        // Draw point labels every 3 hours + selected point
        ctx.font = '11px "Segoe UI", sans-serif';
        ctx.textAlign = 'center';

        points.forEach((pt, idx) => {
            const isSelected = idx === selectedIndex;

            if (idx % 3 === 0 || isSelected) {
                // Time label on X axis
                ctx.fillStyle = isSelected ? '#ffd166' : 'rgba(255, 255, 255, 0.78)';
                ctx.fillText(pt.item.label, pt.x, h - 10);

                // Value label above point
                ctx.fillStyle = '#ffffff';
                ctx.fillText(`${pt.value}${getMetricSuffix()}`, pt.x, pt.y - 10);
            }

            if (isSelected) {
                // Vertical highlight line
                ctx.save();
                ctx.strokeStyle = 'rgba(255, 209, 102, 0.55)';
                ctx.setLineDash([4, 4]);
                ctx.beginPath();
                ctx.moveTo(pt.x, padTop);
                ctx.lineTo(pt.x, h - padBottom);
                ctx.stroke();
                ctx.restore();

                // Highlight dot
                ctx.fillStyle = '#ffd166';
                ctx.strokeStyle = '#ffffff';
                ctx.lineWidth = 2.5;
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, 6, 0, Math.PI * 2);
                ctx.fill();
                ctx.stroke();
            }
        });
    }

    canvas.addEventListener('mousemove', (e) => {
        if (!points.length) return;
        const rect = canvas.getBoundingClientRect();
        const mouseX = e.clientX - rect.left;

        let nearest = points[0];
        let minDist = Infinity;
        points.forEach((pt) => {
            const dist = Math.abs(pt.x - mouseX);
            if (dist < minDist) {
                minDist = dist;
                nearest = pt;
            }
        });

        tooltip.style.display = 'block';
        tooltip.style.left = nearest.x + 'px';
        tooltip.style.top = nearest.y + 'px';
        tooltip.innerHTML = `<strong>${nearest.item.label}</strong> • ${nearest.value}${getMetricSuffix()}<br>${nearest.item.condition} • Rain ${nearest.item.rain_chance}%`;
    });

    canvas.addEventListener('mouseleave', () => {
        tooltip.style.display = 'none';
    });

    window.addEventListener('resize', draw);

    return {
        update(data, currentUnit, metric, hourIdx) {
            hourlyData = data || [];
            unit = currentUnit || 'C';
            if (metric) activeMetric = metric;
            if (typeof hourIdx === 'number') selectedIndex = hourIdx;
            draw();
        },
        setMetric(metric) {
            activeMetric = metric;
            draw();
        },
        setSelectedHour(idx) {
            selectedIndex = idx;
            draw();
        },
        setUnit(currentUnit) {
            unit = currentUnit;
            draw();
        }
    };
})();
