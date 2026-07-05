import styled from 'styled-components/macro';
import tw, { theme } from 'twin.macro';

const SubNavigation = styled.div`
    ${tw`w-full overflow-x-auto`};
    background: var(--velora-navbar) !important;
    backdrop-filter: blur(var(--velora-blur)) !important;
    -webkit-backdrop-filter: blur(var(--velora-blur)) !important;
    border-bottom: 1px solid var(--velora-border) !important;

    & > div {
        ${tw`flex items-center text-sm mx-auto px-2`};
        max-width: 1200px;
        height: 48px;

        & > a,
        & > div {
            ${tw`inline-block py-3 px-4 text-neutral-400 no-underline whitespace-nowrap transition-all duration-150`};
            height: 100%;
            display: flex;
            align-items: center;

            &:not(:first-of-type) {
                ${tw`ml-2`};
            }

            &:hover {
                color: #fff !important;
                background: rgba(255, 255, 255, 0.02) !important;
            }

            &:active,
            &.active {
                color: #fff !important;
                box-shadow: inset 0 -2px var(--velora-accent) !important;
            }
        }
    }
`;

export default SubNavigation;
