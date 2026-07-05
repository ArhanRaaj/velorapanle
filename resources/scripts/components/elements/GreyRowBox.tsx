import styled from 'styled-components/macro';
import tw from 'twin.macro';

export default styled.div<{ $hoverable?: boolean }>`
    ${tw`flex no-underline text-neutral-100 items-center p-5 transition-all duration-300 overflow-hidden`};
    background: var(--velora-card) !important;
    backdrop-filter: blur(var(--velora-blur)) !important;
    -webkit-backdrop-filter: blur(var(--velora-blur)) !important;
    border: 1px solid var(--velora-border) !important;
    border-radius: var(--velora-radius) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;

    ${(props) => props.$hoverable !== false && `
        &:hover {
            border-color: rgba(255, 255, 255, 0.15) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25) !important;
        }
    `};

    & .icon {
        ${tw`rounded-xl w-12 h-12 flex items-center justify-center p-3 transition-colors duration-150`};
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid var(--velora-border) !important;
        color: var(--velora-accent) !important;
    }
`;
