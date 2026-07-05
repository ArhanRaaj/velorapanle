import React, { memo } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconProp } from '@fortawesome/fontawesome-svg-core';
import tw from 'twin.macro';
import isEqual from 'react-fast-compare';

interface Props {
    icon?: IconProp;
    title: string | React.ReactNode;
    className?: string;
    children: React.ReactNode;
}

const TitledGreyBox = ({ icon, title, children, className }: Props) => (
    <div 
        className={className}
        style={{
            background: 'var(--velora-card)',
            backdropFilter: 'blur(var(--velora-blur))',
            WebkitBackdropFilter: 'blur(var(--velora-blur))',
            border: '1px solid var(--velora-border)',
            borderRadius: 'var(--velora-radius)',
            boxShadow: '0 8px 32px 0 rgba(0, 0, 0, 0.25)',
            overflow: 'hidden'
        }}
    >
        <div 
            css={tw`p-4 border-b`}
            style={{
                background: 'rgba(255, 255, 255, 0.01)',
                borderColor: 'var(--velora-border)'
            }}
        >
            {typeof title === 'string' ? (
                <p css={tw`text-sm font-bold uppercase tracking-wider text-white`}>
                    {icon && <FontAwesomeIcon icon={icon} css={tw`mr-2 text-[var(--velora-accent)]`} />}
                    {title}
                </p>
            ) : (
                title
            )}
        </div>
        <div css={tw`p-5 text-neutral-200`}>{children}</div>
    </div>
);

export default memo(TitledGreyBox, isEqual);
