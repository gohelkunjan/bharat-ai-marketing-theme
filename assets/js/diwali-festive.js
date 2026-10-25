/**
 * Bharat AI Marketing — Indian Festival Diwali Celebration Engine
 *
 * Features:
 *  - Dipak (Diya / Deepam) with realistic flickering flame & golden aura
 *  - Fire Rocket with ascending smoke trail and multi-color starburst explosion
 *  - Flower Pot (Anar / Kothi) with roaring golden spark fountain
 *  - Chakedi (Chakri / Ground Spinner) with centrifugal spinning spark corona
 *  - Floating interactive Diwali toggle & festive landing page atmosphere
 *  - Synthesized Web Audio API sound effects (100% self-contained, no external files)
 */
(function() {
    'use strict';

    // Configuration from WordPress or sensible defaults
    var config = window.bharatDiwaliConfig || {
        enabled: true,
        isFrontPage: true
    };

    var adminEnabled = Boolean(config.enabled);
    if (!adminEnabled) {
        // If disabled in WordPress Admin, immediately reset local storage
        localStorage.setItem('bharat_diwali_mode', '0');
    }

    // Check localStorage preference; strictly require adminEnabled
    var storedPreference = localStorage.getItem('bharat_diwali_mode');
    var isDiwaliActive = adminEnabled && (storedPreference !== '0');

    // Audio synthesizer context (initialized on first user interaction)
    var audioCtx = null;
    var soundEnabled = false;

    function initAudio() {
        if (!audioCtx && (window.AudioContext || window.webkitAudioContext)) {
            var AudioContextClass = window.AudioContext || window.webkitAudioContext;
            audioCtx = new AudioContextClass();
        }
        if (audioCtx && audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
    }

    // Synthesize authentic firecracker sound (safe, lightweight, no audio files)
    function playCrackerSound(type) {
        if (!soundEnabled) return;
        try {
            initAudio();
            if (!audioCtx) return;
            var now = audioCtx.currentTime;

            if (type === 'rocket-launch') {
                // Rocket whoosh whistle
                var osc = audioCtx.createOscillator();
                var gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(400, now);
                osc.frequency.exponentialRampToValueAtTime(1400, now + 0.55);
                gain.gain.setValueAtTime(0.08, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.55);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.56);
            } else if (type === 'rocket-burst') {
                // Rocket boom explosion with crackle
                var bufferSize = audioCtx.sampleRate * 0.35;
                var buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
                var data = buffer.getChannelData(0);
                for (var i = 0; i < bufferSize; i++) {
                    data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (audioCtx.sampleRate * 0.08));
                }
                var noise = audioCtx.createBufferSource();
                noise.buffer = buffer;

                var filter = audioCtx.createBiquadFilter();
                filter.type = 'lowpass';
                filter.frequency.setValueAtTime(1200, now);
                filter.frequency.exponentialRampToValueAtTime(150, now + 0.35);

                var burstGain = audioCtx.createGain();
                burstGain.gain.setValueAtTime(0.18, now);
                burstGain.gain.exponentialRampToValueAtTime(0.001, now + 0.35);

                noise.connect(filter);
                filter.connect(burstGain);
                burstGain.connect(audioCtx.destination);
                noise.start(now);
            } else if (type === 'sparkler') {
                // Subtle sizzle/crackle for anar/chakri
                var szBuffer = audioCtx.createBuffer(1, audioCtx.sampleRate * 0.15, audioCtx.sampleRate);
                var szData = szBuffer.getChannelData(0);
                for (var j = 0; j < szBuffer.length; j++) {
                    szData[j] = (Math.random() * 2 - 1) * 0.15;
                }
                var szNoise = audioCtx.createBufferSource();
                szNoise.buffer = szBuffer;
                var szFilter = audioCtx.createBiquadFilter();
                szFilter.type = 'highpass';
                szFilter.frequency.setValueAtTime(2500, now);
                var szGain = audioCtx.createGain();
                szGain.gain.setValueAtTime(0.04, now);
                szGain.gain.exponentialRampToValueAtTime(0.001, now + 0.15);
                szNoise.connect(szFilter);
                szFilter.connect(szGain);
                szGain.connect(audioCtx.destination);
                szNoise.start(now);
            }
        } catch (e) {
            // Graceful fallback if Web Audio is restricted
        }
    }

    // Festive Color Palettes
    var fireworkPalettes = [
        ['#fbbf24', '#f59e0b', '#d97706', '#ffffff'], // Royal Gold & White
        ['#ef4444', '#f97316', '#fef08a', '#dc2626'], // Ruby Red & Saffron
        ['#06b6d4', '#3b82f6', '#93c5fd', '#ffffff'], // Electric Cyan & Sapphire
        ['#ec4899', '#a855f7', '#fbcfe8', '#ffffff'], // Festive Magenta & Violet
        ['#10b981', '#34d399', '#a7f3d0', '#fef08a']  // Emerald Green & Gold
    ];

    // Global simulation state
    var canvas, ctx;
    var animFrameId = null;
    var rockets = [];
    var particles = [];
    var anarSparks = [];
    var chakriSparks = [];
    var ambientEmberList = [];
    var lastRocketTime = 0;
    var isRunning = false;

    // Dimensions
    var width = 0;
    var height = 0;

    function resizeCanvas() {
        if (!canvas) return;
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width = width + 'px';
        canvas.style.height = height + 'px';
        if (ctx) {
            ctx.scale(dpr, dpr);
        }
    }

    // Rocket Object
    function Rocket(startX, startY, targetX, targetY) {
        this.x = startX;
        this.y = startY;
        this.startX = startX;
        this.startY = startY;
        this.targetX = targetX;
        this.targetY = targetY;

        var angle = Math.atan2(targetY - startY, targetX - startX);
        var distance = Math.hypot(targetX - startX, targetY - startY);
        var speed = Math.min(Math.max(distance / 28, 14), 22);

        this.vx = Math.cos(angle) * speed;
        this.vy = Math.sin(angle) * speed;
        this.alive = true;
        this.trail = [];
        this.palette = fireworkPalettes[Math.floor(Math.random() * fireworkPalettes.length)];

        playCrackerSound('rocket-launch');
    }

    Rocket.prototype.update = function() {
        this.trail.push({ x: this.x, y: this.y, alpha: 1 });
        if (this.trail.length > 8) {
            this.trail.shift();
        }

        // Add tail smoke/spark particles
        if (Math.random() > 0.25) {
            particles.push({
                x: this.x + (Math.random() * 4 - 2),
                y: this.y + (Math.random() * 4),
                vx: (Math.random() - 0.5) * 1.5,
                vy: Math.random() * 2 + 1,
                color: '#f59e0b',
                alpha: 0.8,
                decay: 0.05,
                size: Math.random() * 2.5 + 1.5
            });
        }

        this.x += this.vx;
        this.y += this.vy;
        this.vy += 0.12; // subtle gravity

        // Check apex / arrival
        var reachedTarget = (this.vy >= -1) || (this.y <= this.targetY);
        if (reachedTarget || this.y < 80) {
            this.explode();
            this.alive = false;
        }
    };

    Rocket.prototype.explode = function() {
        playCrackerSound('rocket-burst');
        var sparkCount = Math.floor(Math.random() * 35) + 65;
        var baseHue = this.palette;

        for (var i = 0; i < sparkCount; i++) {
            var angle = (Math.PI * 2 * i) / sparkCount + (Math.random() - 0.5) * 0.3;
            var speed = Math.random() * 6.5 + 1.8;
            var color = baseHue[Math.floor(Math.random() * baseHue.length)];

            particles.push({
                x: this.x,
                y: this.y,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed,
                color: color,
                alpha: 1,
                decay: Math.random() * 0.015 + 0.012,
                size: Math.random() * 3 + 2,
                friction: 0.96,
                gravity: 0.08,
                flicker: Math.random() > 0.4
            });
        }
    };

    Rocket.prototype.draw = function(c) {
        // Draw trailing tail
        for (var i = 0; i < this.trail.length; i++) {
            var pt = this.trail[i];
            var factor = (i + 1) / this.trail.length;
            c.beginPath();
            c.arc(pt.x, pt.y, 2 * factor, 0, Math.PI * 2);
            c.fillStyle = 'rgba(251, 191, 36, ' + (factor * 0.7) + ')';
            c.fill();
        }

        // Draw rocket head
        c.save();
        c.translate(this.x, this.y);
        var rot = Math.atan2(this.vy, this.vx) + Math.PI / 2;
        c.rotate(rot);

        // Rocket body
        c.fillStyle = '#dc2626';
        c.fillRect(-2.5, -8, 5, 12);
        // Golden nose cone
        c.beginPath();
        c.moveTo(0, -14);
        c.lineTo(-3, -8);
        c.lineTo(3, -8);
        c.closePath();
        c.fillStyle = '#fbbf24';
        c.fill();

        // Guide stick
        c.strokeStyle = '#78350f';
        c.lineWidth = 1;
        c.beginPath();
        c.moveTo(0, 4);
        c.lineTo(0, 18);
        c.stroke();
        c.restore();
    };

    // Flower Pot (Anar) Spark Generator
    function updateAnarSparks(anarEl) {
        if (!anarEl) return;
        var rect = anarEl.getBoundingClientRect();
        // Spout tip coordinates
        var nozzleX = rect.left + rect.width / 2;
        var nozzleY = rect.top + 10;

        // Generate high fountain sparks
        for (var i = 0; i < 4; i++) {
            var angle = -Math.PI / 2 + (Math.random() - 0.5) * 0.75; // Upward cone
            var speed = Math.random() * 9 + 7;
            var goldColors = ['#ffffff', '#fef08a', '#fbbf24', '#f59e0b', '#f97316'];
            anarSparks.push({
                x: nozzleX + (Math.random() * 6 - 3),
                y: nozzleY,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed,
                color: goldColors[Math.floor(Math.random() * goldColors.length)],
                alpha: 1,
                decay: Math.random() * 0.02 + 0.015,
                size: Math.random() * 2.8 + 1.2,
                friction: 0.97,
                gravity: 0.28
            });
        }
    }

    // Chakedi (Chakri) Radial Spark Generator
    function updateChakriSparks(chakriEl) {
        if (!chakriEl) return;
        var rect = chakriEl.getBoundingClientRect();
        var centerX = rect.left + rect.width / 2;
        var centerY = rect.top + rect.height / 2;

        for (var i = 0; i < 5; i++) {
            var angle = Math.random() * Math.PI * 2;
            var speed = Math.random() * 5 + 3.5;
            var colors = ['#ffffff', '#fde047', '#f97316', '#ef4444', '#38bdf8'];
            chakriSparks.push({
                x: centerX + Math.cos(angle) * 12,
                y: centerY + Math.sin(angle) * 12,
                vx: Math.cos(angle + 0.3) * speed, // Tangential whirling direction
                vy: Math.sin(angle + 0.3) * speed,
                color: colors[Math.floor(Math.random() * colors.length)],
                alpha: 1,
                decay: Math.random() * 0.035 + 0.02,
                size: Math.random() * 2.2 + 1,
                friction: 0.95,
                gravity: 0.05
            });
        }
    }

    // Ambient floating golden diya sparkles
    function initAmbientEmbers() {
        ambientEmberList = [];
        for (var i = 0; i < 30; i++) {
            ambientEmberList.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.4,
                vy: -Math.random() * 0.5 - 0.2,
                size: Math.random() * 2.2 + 0.8,
                alpha: Math.random() * 0.6 + 0.2,
                pulse: Math.random() * Math.PI * 2,
                color: Math.random() > 0.3 ? '#fbbf24' : '#f59e0b'
            });
        }
    }

    // Main animation loop
    function loop(timestamp) {
        if (!isRunning || !ctx) return;

        ctx.clearRect(0, 0, width, height);

        // Draw & update ambient embers
        for (var e = 0; e < ambientEmberList.length; e++) {
            var emb = ambientEmberList[e];
            emb.x += emb.vx;
            emb.y += emb.vy;
            emb.pulse += 0.03;
            var currentAlpha = emb.alpha * (0.6 + 0.4 * Math.sin(emb.pulse));

            if (emb.y < -10) {
                emb.y = height + 10;
                emb.x = Math.random() * width;
            }
            if (emb.x < -10) emb.x = width + 10;
            if (emb.x > width + 10) emb.x = -10;

            ctx.beginPath();
            ctx.arc(emb.x, emb.y, emb.size, 0, Math.PI * 2);
            ctx.fillStyle = emb.color;
            ctx.globalAlpha = Math.max(currentAlpha, 0);
            ctx.fill();
        }
        ctx.globalAlpha = 1;

        // Auto-launch rockets periodically
        if (timestamp - lastRocketTime > 4500) {
            launchAutoRocket();
            lastRocketTime = timestamp;
        }

        // Anar flower pot sparks
        var anarEl = document.getElementById('bharat-diwali-anar-prop');
        if (anarEl) {
            updateAnarSparks(anarEl);
        }

        // Chakedi chakri sparks
        var chakriEl = document.getElementById('bharat-diwali-chakri-prop');
        if (chakriEl) {
            updateChakriSparks(chakriEl);
        }

        // Render & update active rockets
        for (var r = rockets.length - 1; r >= 0; r--) {
            var rk = rockets[r];
            rk.update();
            if (rk.alive) {
                rk.draw(ctx);
            } else {
                rockets.splice(r, 1);
            }
        }

        // Render & update starburst particles
        for (var p = particles.length - 1; p >= 0; p--) {
            var pt = particles[p];
            pt.x += pt.vx;
            pt.y += pt.vy;
            pt.vx *= (pt.friction || 0.98);
            pt.vy *= (pt.friction || 0.98);
            pt.vy += (pt.gravity || 0.05);
            pt.alpha -= pt.decay;

            if (pt.alpha <= 0) {
                particles.splice(p, 1);
                continue;
            }

            var displayAlpha = pt.alpha;
            if (pt.flicker && Math.random() > 0.3) {
                displayAlpha *= 0.6;
            }

            ctx.beginPath();
            ctx.arc(pt.x, pt.y, pt.size, 0, Math.PI * 2);
            ctx.fillStyle = pt.color;
            ctx.globalAlpha = Math.max(displayAlpha, 0);
            ctx.fill();
        }
        ctx.globalAlpha = 1;

        // Render Anar sparks
        for (var a = anarSparks.length - 1; a >= 0; a--) {
            var asp = anarSparks[a];
            asp.x += asp.vx;
            asp.y += asp.vy;
            asp.vx *= asp.friction;
            asp.vy *= asp.friction;
            asp.vy += asp.gravity;
            asp.alpha -= asp.decay;

            if (asp.alpha <= 0) {
                anarSparks.splice(a, 1);
                continue;
            }

            ctx.beginPath();
            ctx.arc(asp.x, asp.y, asp.size, 0, Math.PI * 2);
            ctx.fillStyle = asp.color;
            ctx.globalAlpha = Math.max(asp.alpha, 0);
            ctx.fill();
        }
        ctx.globalAlpha = 1;

        // Render Chakri sparks
        for (var c = chakriSparks.length - 1; c >= 0; c--) {
            var csp = chakriSparks[c];
            csp.x += csp.vx;
            csp.y += csp.vy;
            csp.vx *= csp.friction;
            csp.vy *= csp.friction;
            csp.vy += csp.gravity;
            csp.alpha -= csp.decay;

            if (csp.alpha <= 0) {
                chakriSparks.splice(c, 1);
                continue;
            }

            ctx.beginPath();
            ctx.arc(csp.x, csp.y, csp.size, 0, Math.PI * 2);
            ctx.fillStyle = csp.color;
            ctx.globalAlpha = Math.max(csp.alpha, 0);
            ctx.fill();
        }
        ctx.globalAlpha = 1;

        animFrameId = requestAnimationFrame(loop);
    }

    function launchAutoRocket() {
        var startX = width * (0.2 + Math.random() * 0.6);
        var startY = height + 10;
        var targetX = startX + (Math.random() - 0.5) * 160;
        var targetY = height * (0.15 + Math.random() * 0.28);
        rockets.push(new Rocket(startX, startY, targetX, targetY));
    }

    function launchCustomRocket(targetX, targetY) {
        var startX = targetX + (Math.random() - 0.5) * 80;
        var startY = height + 10;
        rockets.push(new Rocket(startX, startY, targetX, targetY));
    }

    // Toggle Diwali Celebration On/Off
    function setDiwaliMode(active, savePref) {
        isDiwaliActive = Boolean(active);
        if (savePref) {
            localStorage.setItem('bharat_diwali_mode', isDiwaliActive ? '1' : '0');
        }

        var root = document.documentElement;
        var stage = document.getElementById('bharat-diwali-stage');
        var toran = document.querySelector('.bharat-diwali-toran');
        var toggleInput = document.getElementById('bharat-floating-diwali-toggle');
        var toggleBtn = document.getElementById('bharat-diwali-toggle-btn');
        var promoBar = document.getElementById('bharat-promo-bar');

        if (isDiwaliActive) {
            root.classList.add('bharat-diwali-active');
            if (stage) stage.style.setProperty('display', 'block', 'important');
            if (toran) toran.style.setProperty('display', 'block', 'important');
            if (toggleInput) toggleInput.checked = true;
            if (toggleBtn) toggleBtn.setAttribute('aria-pressed', 'true');
            if (promoBar) promoBar.classList.add('bharat-promo-bar--diwali');

            // Start particle animation engine
            if (!isRunning) {
                isRunning = true;
                resizeCanvas();
                initAmbientEmbers();
                lastRocketTime = performance.now();
                animFrameId = requestAnimationFrame(loop);
                // Launch initial welcome fireworks!
                setTimeout(launchAutoRocket, 300);
                setTimeout(launchAutoRocket, 900);
            }
        } else {
            root.classList.remove('bharat-diwali-active');
            if (stage) stage.style.setProperty('display', 'none', 'important');
            if (toran) toran.style.setProperty('display', 'none', 'important');
            if (toggleInput) toggleInput.checked = false;
            if (toggleBtn) toggleBtn.setAttribute('aria-pressed', 'false');
            if (promoBar) promoBar.classList.remove('bharat-promo-bar--diwali');

            isRunning = false;
            if (animFrameId) {
                cancelAnimationFrame(animFrameId);
                animFrameId = null;
            }
            if (ctx && canvas) {
                ctx.clearRect(0, 0, width, height);
            }
            rockets = [];
            particles = [];
            anarSparks = [];
            chakriSparks = [];
        }
    }

    // Interactive props setup (Diyas, Anar, Chakri, Rocket Launcher)
    function attachInteractiveProps() {
        // Clicking left/right Diyas triggers celebratory golden stars & blessing
        var diyas = document.querySelectorAll('.bharat-diwali-diya');
        diyas.forEach(function(diya) {
            diya.addEventListener('click', function(e) {
                e.stopPropagation();
                initAudio();
                playCrackerSound('sparkler');
                var rect = diya.getBoundingClientRect();
                var cx = rect.left + rect.width / 2;
                var cy = rect.top + rect.height / 2;
                // Emit golden starburst from diya
                for (var i = 0; i < 28; i++) {
                    var ang = Math.random() * Math.PI * 2;
                    var spd = Math.random() * 4 + 2;
                    particles.push({
                        x: cx,
                        y: cy - 10,
                        vx: Math.cos(ang) * spd,
                        vy: Math.sin(ang) * spd - 1.5,
                        color: Math.random() > 0.4 ? '#fbbf24' : '#f59e0b',
                        alpha: 1,
                        decay: 0.025,
                        size: Math.random() * 3 + 2,
                        friction: 0.96,
                        gravity: 0.06
                    });
                }
                // Show floating blessing tooltip
                showDiwaliToast('🪔 Shubh Deepavali! May your life be filled with prosperity & light! ✨');
            });
        });

        // Clicking the Anar triggers extra high-power eruption
        var anarEl = document.getElementById('bharat-diwali-anar-prop');
        if (anarEl) {
            anarEl.addEventListener('click', function(e) {
                e.stopPropagation();
                initAudio();
                playCrackerSound('sparkler');
                var rect = anarEl.getBoundingClientRect();
                var nx = rect.left + rect.width / 2;
                var ny = rect.top + 8;
                for (var i = 0; i < 40; i++) {
                    var ang = -Math.PI / 2 + (Math.random() - 0.5) * 0.9;
                    var spd = Math.random() * 12 + 8;
                    anarSparks.push({
                        x: nx,
                        y: ny,
                        vx: Math.cos(ang) * spd,
                        vy: Math.sin(ang) * spd,
                        color: '#ffffff',
                        alpha: 1,
                        decay: 0.015,
                        size: Math.random() * 3 + 1.5,
                        friction: 0.97,
                        gravity: 0.25
                    });
                }
            });
        }

        // Clicking the Chakri boosts its spinning speed and launches rainbow sparkles
        var chakriEl = document.getElementById('bharat-diwali-chakri-prop');
        if (chakriEl) {
            chakriEl.addEventListener('click', function(e) {
                e.stopPropagation();
                initAudio();
                playCrackerSound('sparkler');
                chakriEl.classList.add('chakri-turbo');
                setTimeout(function() { chakriEl.classList.remove('chakri-turbo'); }, 1200);
            });
        }

        // Rocket Launcher button / prop
        var launchBtn = document.getElementById('bharat-diwali-launch-trigger');
        if (launchBtn) {
            launchBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                initAudio();
                launchAutoRocket();
            });
        }

        // Sound Toggle
        var soundBtn = document.getElementById('bharat-diwali-sound-toggle');
        if (soundBtn) {
            soundBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                initAudio();
                soundEnabled = !soundEnabled;
                soundBtn.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
                var icon = soundBtn.querySelector('.sound-icon');
                if (icon) {
                    icon.textContent = soundEnabled ? '🔊' : '🔇';
                }
                var lbl = soundBtn.querySelector('.sound-label');
                if (lbl) {
                    lbl.textContent = soundEnabled ? 'Sound ON' : 'Sound OFF';
                }
                if (soundEnabled) {
                    playCrackerSound('sparkler');
                }
            });
        }

        // Click on document to launch interactive rocket if Diwali mode is ON
        document.addEventListener('click', function(e) {
            if (!isDiwaliActive) return;
            // Don't intercept clicks on links, buttons, inputs, or widget controls
            var target = e.target;
            if (target.closest('a, button, input, select, textarea, .bharat-diwali-floating-widget, .bharat-diwali-prop, #bharat-promo-bar')) {
                return;
            }
            initAudio();
            launchCustomRocket(e.clientX, Math.max(e.clientY, 80));
        });
    }

    // Temporary blessing toast
    var toastTimeout = null;
    function showDiwaliToast(message) {
        var toast = document.getElementById('bharat-diwali-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'bharat-diwali-toast';
            toast.className = 'bharat-diwali-toast';
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.classList.add('is-visible');
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(function() {
            toast.classList.remove('is-visible');
        }, 3200);
    }

    // Setup DOM and listeners on DOMContentLoaded
    function initialize() {
        canvas = document.getElementById('bharat-diwali-canvas');
        if (canvas) {
            ctx = canvas.getContext('2d');
            window.addEventListener('resize', resizeCanvas);
        }

        // Floating Toggle Input
        var toggleCheckbox = document.getElementById('bharat-floating-diwali-toggle');
        if (toggleCheckbox) {
            toggleCheckbox.addEventListener('change', function() {
                initAudio();
                setDiwaliMode(this.checked, true);
            });
        }

        // Handle page visibility change (pause when tab hidden to save CPU/battery)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                if (animFrameId) {
                    cancelAnimationFrame(animFrameId);
                    animFrameId = null;
                }
            } else if (isDiwaliActive && !animFrameId) {
                lastRocketTime = performance.now();
                animFrameId = requestAnimationFrame(loop);
            }
        });

        attachInteractiveProps();

        // Apply initial mode
        setDiwaliMode(isDiwaliActive, false);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
})();
