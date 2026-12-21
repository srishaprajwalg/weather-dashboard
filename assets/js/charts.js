/**
 * assets/js/charts.js
 * ---------------------------------------------------------
 * Pure HTML5 Canvas 24-Hour Area Curve Chart with optional
 * second city comparison overlay & hover tooltips.
 */

const WeatherChart = (() => {
    const canvas = document.getElementById('hourly-chart');
    const tooltip = document.getElementById('chart-tooltip');
    const ctx = canvas.getContext('2d');

    let hourlyData = [];
    let compareHourly = null;
    let compareCityName = '';
    let activeMetric = 'temp';
    let unit = 'C';
    let selectedIndex = 0;
    let points = [];
    let comparePoints = [];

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

    function drawSmoothCurve(pts) {
        ctx.beginPath();
        pts.forEach((pt, i) => {
            if (i === 0) {
                ctx.moveTo(pt.x, pt.y);
            } else {
                const prev = pts[i - 1];
                const midX = (prev.x + pt.x) / 2;
                ctx.quadraticCurveTo(prev.x, prev.y, midX, (prev.y + pt.y) / 2);
                if (i === pts.length - 1) ctx.lineTo(pt.x, pt.y);
            }
        });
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

        let allValues = hourlyData.map(getMetricValue);
        if (compareHourly && compareHourly.length) {
            allValues = allValues.concat(compareHourly.map(getMetricValue));
        }

        let minVal = Math.min(...allValues);
        let maxVal = Math.max(...allValues);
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

        comparePoints = [];
        if (compareHourly && compareHourly.length) {
            comparePoints = compareHourly.map((item, idx) => {
                const x = padLeft + (idx / (compareHourly.length - 1)) * plotW;
                const ratio = (getMetricValue(item) - minVal) / (maxVal - minVal);
                const y = padTop + plotH - ratio * plotH;
                return { x, y, item, value: getMetricValue(item) };
            });
        }

        // Grid lines
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.12)';
        ctx.lineWidth = 1;
        for (let g = 0; g <= 3; g++) {
            const gy = padTop + (g / 3) * plotH;
            ctx.beginPath();
            ctx.moveTo(padLeft, gy);
            ctx.lineTo(w - padRight, gy);
            ctx.stroke();
        }

        // Primary curve + fill
        const colors = getColors();
        drawSmoothCurve(points);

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

        ctx.strokeStyle = colors.stroke;
        ctx.lineWidth = 3;
        ctx.stroke();

        // Comparison city dashed curve
        if (comparePoints.length) {
            ctx.save();
            drawSmoothCurve(comparePoints);
            ctx.strokeStyle = '#ff8a65';
            ctx.lineWidth = 2.6;
            ctx.setLineDash([6, 4]);
            ctx.stroke();
            ctx.restore();
        }

        // Labels & selected highlight
        ctx.font = '11px "Segoe UI", sans-serif';
        ctx.textAlign = 'center';

        points.forEach((pt, idx) => {
            const isSelected = idx === selectedIndex;

            if (idx % 3 === 0 || isSelected) {
                ctx.fillStyle = isSelected ? '#ffd166' : 'rgba(255, 255, 255, 0.78)';
                ctx.fillText(pt.item.label, pt.x, h - 10);

                ctx.fillStyle = '#ffffff';
                ctx.fillText(`${pt.value}${getMetricSuffix()}`, pt.x, pt.y - 10);
            }

            if (isSelected) {
                ctx.save();
                ctx.strokeStyle = 'rgba(255, 209, 102, 0.55)';
                ctx.setLineDash([4, 4]);
                ctx.beginPath();
                ctx.moveTo(pt.x, padTop);
                ctx.lineTo(pt.x, h - padBottom);
                ctx.stroke();
                ctx.restore();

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

        let nearestIdx = 0;
        let minDist = Infinity;
        points.forEach((pt, i) => {
            const dist = Math.abs(pt.x - mouseX);
            if (dist < minDist) {
                minDist = dist;
                nearestIdx = i;
            }
        });

        const nearest = points[nearestIdx];
        let html = `<strong>${nearest.item.label}</strong> • ${nearest.value}${getMetricSuffix()}<br>${nearest.item.condition} • Rain ${nearest.item.rain_chance}%`;
        if (comparePoints[nearestIdx]) {
            html += `<br><span style="color:#ff8a65;">${compareCityName}: ${comparePoints[nearestIdx].value}${getMetricSuffix()}</span>`;
        }

        tooltip.style.display = 'block';
        tooltip.style.left = nearest.x + 'px';
        tooltip.style.top = nearest.y + 'px';
        tooltip.innerHTML = html;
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
        setCompare(data, cityName) {
            compareHourly = data || null;
            compareCityName = cityName || '';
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
