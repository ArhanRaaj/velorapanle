import React from 'react';
import { useVelora } from './VeloraThemeContext';

export const AuroraBackground: React.FC = () => {
    const { settings } = useVelora();
    const bgType = settings.background.type;
    const bgOpacity = settings.background.opacity / 100;
    const bgBlur = settings.background.blur;
    const overlayColor = settings.background.overlay_color;
    const overlayOpacity = settings.background.overlay_opacity / 100;
    const wallpapers = settings.background.wallpapers;
    const videoUrl = settings.background.video_url;

    if (bgType === 'none') {
        return null;
    }

    return (
        <div 
            className="velora-background-container"
            style={{
                position: 'fixed',
                top: 0,
                left: 0,
                width: '100vw',
                height: '100vh',
                zIndex: -2,
                overflow: 'hidden',
                pointerEvents: 'none',
            }}
        >
            {bgType === 'aurora' && (
                <>
                    <div 
                        className="blob blob-1" 
                        style={{
                            position: 'absolute',
                            top: '-15%',
                            right: '-10%',
                            width: '60vw',
                            height: '60vw',
                            borderRadius: '50%',
                            background: `radial-gradient(circle, ${settings.theme.accent_color}1a 0%, transparent 70%)`,
                            filter: `blur(${bgBlur + 30}px)`,
                            animation: 'aurora-float-1 30s infinite alternate ease-in-out',
                        }}
                    />
                    <div 
                        className="blob blob-2" 
                        style={{
                            position: 'absolute',
                            bottom: '-15%',
                            left: '-10%',
                            width: '60vw',
                            height: '60vw',
                            borderRadius: '50%',
                            background: `radial-gradient(circle, #a855f712 0%, transparent 70%)`,
                            filter: `blur(${bgBlur + 30}px)`,
                            animation: 'aurora-float-2 40s infinite alternate ease-in-out',
                        }}
                    />
                </>
            )}

            {bgType === 'wallpaper' && wallpapers.length > 0 && (
                <div 
                    style={{
                        width: '100%',
                        height: '100%',
                        backgroundImage: `url(${wallpapers[0]})`,
                        backgroundPosition: 'center center',
                        backgroundRepeat: 'no-repeat',
                        backgroundSize: 'cover',
                        opacity: bgOpacity,
                        filter: `blur(${bgBlur}px)`,
                    }}
                />
            )}

            {bgType === 'video' && videoUrl && (
                <video 
                    autoPlay 
                    loop 
                    muted 
                    playsInline 
                    style={{
                        width: '100%',
                        height: '100%',
                        objectFit: 'cover',
                        opacity: bgOpacity,
                        filter: `blur(${bgBlur}px)`,
                    }}
                >
                    <source src={videoUrl} type="video/mp4" />
                </video>
            )}

            {/* Dark overlay to ensure contrast of text elements */}
            <div 
                style={{
                    position: 'absolute',
                    top: 0,
                    left: 0,
                    width: '100%',
                    height: '100%',
                    backgroundColor: overlayColor,
                    opacity: overlayOpacity,
                }}
            />

            {/* Inject animation keyframes */}
            <style dangerouslySetInnerHTML={{__html: `
                @keyframes aurora-float-1 {
                    0% { transform: translate(0, 0) scale(1); }
                    50% { transform: translate(-10%, 15%) scale(1.1); }
                    100% { transform: translate(5%, -5%) scale(0.95); }
                }
                @keyframes aurora-float-2 {
                    0% { transform: translate(0, 0) scale(1); }
                    50% { transform: translate(15%, -10%) scale(1.05); }
                    100% { transform: translate(-5%, 5%) scale(0.9); }
                }
            `}} />
        </div>
    );
};
export default AuroraBackground;
