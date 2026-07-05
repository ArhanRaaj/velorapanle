import React from 'react';
import FlashMessageRender from '@/components/FlashMessageRender';
import SpinnerOverlay from '@/components/elements/SpinnerOverlay';
import tw from 'twin.macro';

type Props = Readonly<
    React.DetailedHTMLProps<React.HTMLAttributes<HTMLDivElement>, HTMLDivElement> & {
        title?: string;
        borderColor?: string;
        showFlashes?: string | boolean;
        showLoadingOverlay?: boolean;
    }
>;

const ContentBox = ({ title, borderColor, showFlashes, showLoadingOverlay, children, ...props }: Props) => (
    <div {...props}>
        {title && <h2 css={tw`text-white mb-4 px-2 text-2xl font-bold tracking-tight`}>{title}</h2>}
        {showFlashes && (
            <FlashMessageRender byKey={typeof showFlashes === 'string' ? showFlashes : undefined} css={tw`mb-4`} />
        )}
        <div 
            css={[
                tw`p-6 relative transition-all duration-300`,
                !!borderColor && tw`border-t-2`
            ]}
            style={{
                background: 'var(--velora-card)',
                backdropFilter: 'blur(var(--velora-blur))',
                WebkitBackdropFilter: 'blur(var(--velora-blur))',
                border: '1px solid var(--velora-border)',
                borderRadius: 'var(--velora-radius)',
                boxShadow: '0 10px 40px rgba(0, 0, 0, 0.3)',
                borderColor: borderColor || 'var(--velora-border)'
            }}
        >
            <SpinnerOverlay visible={showLoadingOverlay || false} />
            {children}
        </div>
    </div>
);

export default ContentBox;
