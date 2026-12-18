import katex from 'katex';

interface MathContentProps {
    content: string;
}

export default function MathContent({ content }: MathContentProps) {
    const parts = content.split(/(\$[^$]+\$)/g);

    return (
        <>
            {parts.map((part, index) => {
                if (part.startsWith('$') && part.endsWith('$')) {
                    const formula = part.slice(1, -1);

                    return (
                        <span
                            key={index}
                            dangerouslySetInnerHTML={{
                                __html: katex.renderToString(formula, {
                                    throwOnError: false,
                                    displayMode: false,
                                }),
                            }}
                        />
                    );
                }

                return <span key={index}>{part}</span>;
            })}
        </>
    );
}
