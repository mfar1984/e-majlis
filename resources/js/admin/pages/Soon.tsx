import type { IconName } from '../icons';
import { inShell, Page } from '../layout';
import { useText } from '../lib';
import { Card, Chip, Icon } from '../ui';

/* Halaman sementara bagi modul yang belum dibina: tiada data contoh, supaya tiada siapa menyangka ia sebenar. */
export default function Soon({ module, icon }: { module: string; icon: IconName }) {
    const { t, lines } = useText();

    return (
        <Page
            title={t(`modules.${module}.name`)}
            about={t(`modules.${module}.about`)}
            tabs={
                <div className="tabs" aria-label={t('soon.tabs')}>
                    {lines(`modules.${module}.tabs`).map((tab) => (
                        <span key={tab}>{tab}</span>
                    ))}
                </div>
            }
        >
            <Card className="fill">
                <div className="soon" style={{ flex: 1 }}>
                    <Chip icon={icon} tone="accent" />
                    <h2>{t('soon.title')}</h2>
                    <p>{t('soon.about')}</p>
                    <ul>
                        {lines(`modules.${module}.plan`).map((line) => (
                            <li key={line}>
                                <Icon name="check" />
                                {line}
                            </li>
                        ))}
                    </ul>
                </div>
            </Card>
        </Page>
    );
}

Soon.layout = inShell;
