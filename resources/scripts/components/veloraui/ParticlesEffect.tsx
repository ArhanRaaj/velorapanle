import React, { useEffect, useRef } from 'react';
import { useVelora } from './VeloraThemeContext';

export const ParticlesEffect: React.FC = () => {
    const { settings } = useVelora();
    const effectType = settings.effects.type;
    const canvasRef = useRef<HTMLCanvasElement>(null);

    useEffect(() => {
        if (effectType === 'none' || !canvasRef.current) return;

        const canvas = canvasRef.current;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        let animationFrameId: number;
        let width = (canvas.width = window.innerWidth);
        let height = (canvas.height = window.innerHeight);

        const handleResize = () => {
            if (!canvas) return;
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        };

        window.addEventListener('resize', handleResize);

        // Particle class representing individual items
        class Particle {
            x: number;
            y: number;
            vx: number;
            vy: number;
            size: number;
            color: string;
            alpha: number;

            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 2 + 1;
                this.alpha = Math.random() * 0.5 + 0.1;
                
                if (effectType === 'snow') {
                    this.vx = Math.random() * 0.5 - 0.25;
                    this.vy = Math.random() * 1 + 0.5;
                    this.color = `rgba(255, 255, 255, ${this.alpha})`;
                } else if (effectType === 'rain') {
                    this.vx = -1;
                    this.vy = Math.random() * 4 + 6;
                    this.size = Math.random() * 1 + 1;
                    this.color = `rgba(165, 180, 252, ${this.alpha * 0.6})`;
                } else if (effectType === 'stars') {
                    this.vx = Math.random() * 0.05 - 0.025;
                    this.vy = 0;
                    this.size = Math.random() * 1.5;
                    this.color = `rgba(255, 255, 255, ${this.alpha})`;
                } else { // default particles
                    this.vx = Math.random() * 0.6 - 0.3;
                    this.vy = Math.random() * 0.6 - 0.3;
                    this.color = `${settings.theme.accent_color}`;
                }
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;

                // Wraparound or resets
                if (effectType === 'snow') {
                    if (this.y > height) {
                        this.y = -10;
                        this.x = Math.random() * width;
                    }
                } else if (effectType === 'rain') {
                    if (this.y > height || this.x < 0) {
                        this.y = -20;
                        this.x = Math.random() * (width + 100);
                    }
                } else if (effectType === 'stars') {
                    if (this.x > width) this.x = 0;
                    if (this.x < 0) this.x = width;
                } else {
                    if (this.x > width || this.x < 0) this.vx *= -1;
                    if (this.y > height || this.y < 0) this.vy *= -1;
                }
            }

            draw() {
                if (!ctx) return;
                ctx.beginPath();
                if (effectType === 'rain') {
                    ctx.strokeStyle = this.color;
                    ctx.lineWidth = this.size;
                    ctx.moveTo(this.x, this.y);
                    ctx.lineTo(this.x + this.vx * 1.5, this.y + this.vy * 1.5);
                    ctx.stroke();
                } else {
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    if (effectType === 'stars' || effectType === 'snow') {
                        ctx.fillStyle = this.color;
                    } else {
                        ctx.fillStyle = `rgba(${parseInt(this.color.slice(1,3), 16) || 99}, ${parseInt(this.color.slice(3,5), 16) || 102}, ${parseInt(this.color.slice(5,7), 16) || 241}, ${this.alpha * 0.4})`;
                    }
                    ctx.fill();
                }
            }
        }

        const particleCount = effectType === 'rain' ? 80 : effectType === 'snow' ? 60 : effectType === 'stars' ? 120 : 40;
        const particles: Particle[] = [];
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        const animate = () => {
            ctx.clearRect(0, 0, width, height);

            for (let i = 0; i < particles.length; i++) {
                particles[i].update();
                particles[i].draw();
            }

            // Mouse glow overlay inside React canvas if glow is enabled
            if (settings.effects.mouse_glow && effectType === 'glow') {
                // This is optional since we do mouse glow separately in CSS/JS
            }

            animationFrameId = requestAnimationFrame(animate);
        };

        animate();

        return () => {
            cancelAnimationFrame(animationFrameId);
            window.removeEventListener('resize', handleResize);
        };
    }, [effectType, settings.theme.accent_color]);

    if (effectType === 'none') return null;

    return (
        <canvas
            ref={canvasRef}
            style={{
                position: 'fixed',
                top: 0,
                left: 0,
                width: '100vw',
                height: '100vh',
                zIndex: -1,
                pointerEvents: 'none',
            }}
        />
    );
};
export default ParticlesEffect;
