import React, { useState, useLayoutEffect, useEffect } from 'react';
import { useVelora } from './VeloraThemeContext';

interface RippleButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    className?: string;
}

export const RippleButton: React.FC<RippleButtonProps> = ({ children, className, onClick, ...props }) => {
    const { settings } = useVelora();
    const [coords, setCoords] = useState({ x: -1, y: -1 });
    const [isRippling, setIsRippling] = useState(false);

    useLayoutEffect(() => {
        if (coords.x !== -1 && coords.y !== -1) {
            setIsRippling(true);
        } else {
            setIsRippling(false);
        }
    }, [coords]);

    useEffect(() => {
        if (!isRippling) setCoords({ x: -1, y: -1 });
    }, [isRippling]);

    const handleClick = (e: React.MouseEvent<HTMLButtonElement>) => {
        if (settings.animations.enabled && settings.animations.button_ripple) {
            const rect = e.currentTarget.getBoundingClientRect();
            setCoords({
                x: e.clientX - rect.left,
                y: e.clientY - rect.top,
            });
        }
        if (onClick) {
            onClick(e);
        }
    };

    return (
        <button
            className={`ripple-btn relative overflow-hidden transition-all duration-200 ${className || ''}`}
            onClick={handleClick}
            {...props}
            style={{
                ...props.style,
                position: 'relative',
                overflow: 'hidden',
            }}
        >
            {isRippling && (
                <span
                    className="ripple-element"
                    style={{
                        position: 'absolute',
                        left: coords.x - 10,
                        top: coords.y - 10,
                        width: 20,
                        height: 20,
                        borderRadius: '50%',
                        backgroundColor: 'rgba(255, 255, 255, 0.3)',
                        transform: 'scale(0)',
                        animation: 'ripple-effect 600ms linear',
                        pointerEvents: 'none',
                    }}
                    onAnimationEnd={() => setIsRippling(false)}
                />
            )}
            <span style={{ position: 'relative', zIndex: 1 }}>{children}</span>

            <style dangerouslySetInnerHTML={{__html: `
                @keyframes ripple-effect {
                    to {
                        transform: scale(15);
                        opacity: 0;
                    }
                }
            `}} />
        </button>
    );
};
export default RippleButton;
