import { router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import { inShell, Page } from '../layout';
import { useMe, useText } from '../lib';
import { Card, Field, Icon, Sheet, State, Tabs } from '../ui';

const TABS = ['chip', 'r2', 'smtp', 'whatsapp'] as const;

type Service = (typeof TABS)[number];
type ConnectionState = 'off' | 'untested' | 'connected' | 'failed';
type Values = Record<string, string | number | null>;

type Props = {
    tab: Service;
    values: Values;
    hasSecret: boolean;
    status: { state: ConnectionState; detail: string | null; at: string | null };
    states: Record<Service, ConnectionState>;
};

const STATE_KIND = { off: 'off', untested: 'wait', connected: 'ok', failed: 'bad' } as const;

/* Medan rahsia ialah yang terakhir. Namanya mesti sama dengan App\Support\Settings::SECRETS. */
const FIELDS: Record<Service, { name: string; label?: string; hint?: string; type?: string }[]> = {
    chip: [{ name: 'brand_id' }, { name: 'secret' }],
    r2: [{ name: 'account_id', hint: 'account_id_hint' }, { name: 'bucket' }, { name: 'key' }, { name: 'secret', label: 'r2_secret' }],
    smtp: [{ name: 'host' }, { name: 'port', hint: 'port_hint', type: 'number' }, { name: 'username' }, { name: 'password' }],
    whatsapp: [{ name: 'phone_id' }, { name: 'token' }],
};

function ServiceForm({ service, values, hasSecret, locked }: { service: Service; values: Values; hasSecret: boolean; locked: boolean }) {
    const { t } = useText();
    const fields = FIELDS[service];
    const secret = fields[fields.length - 1].name;
    const { data, setData, put, processing, errors } = useForm<Values>({ ...values, [secret]: '' });

    return (
        <form
            className="fields columns-2"
            onSubmit={(event) => {
                event.preventDefault();
                put(`/admin/integrations/${service}`, { preserveScroll: true, preserveState: 'errors' });
            }}
        >
            {fields.map((field) => (
                <Field
                    key={field.name}
                    label={t(`integrations.${field.label ?? field.name}`)}
                    type={field.name === secret ? 'password' : field.type}
                    autoComplete={field.name === secret ? 'new-password' : 'off'}
                    spellCheck={false}
                    disabled={locked}
                    required={field.name !== secret || !hasSecret}
                    hint={field.name === secret ? t(hasSecret ? 'integrations.saved' : 'integrations.encrypted') : field.hint && t(`integrations.${field.hint}`)}
                    value={data[field.name] ?? ''}
                    error={errors[field.name]}
                    onChange={(event) => setData(field.name, field.type === 'number' ? (event.target.value ? Number(event.target.value) : null) : event.target.value.trimStart())}
                />
            ))}
            {!locked && (
                <div className="row whole">
                    <button className="button primary" disabled={processing}>{t('common.save')}</button>
                </div>
            )}
        </form>
    );
}

export default function Integrations({ tab, values, hasSecret, status, states }: Props) {
    const { t, day, time } = useText();
    const me = useMe();
    const [testing, setTesting] = useState(false);
    const [leaving, setLeaving] = useState(false);
    const mayEdit = me.may('integrations.edit');
    const name = t(`integrations.tabs.${tab}`);

    return (
        <Page
            title={t('modules.integrations.name')}
            about={t('modules.integrations.about')}
            tabs={
                <Tabs
                    current={tab}
                    items={TABS.map((key) => ({ key, label: t(`integrations.tabs.${key}`), href: `/admin/integrations?tab=${key}`, mark: <span className={`dot ${states[key]}`} role="img" aria-label={t(`integrations.states.${states[key]}`)} /> }))}
                />
            }
        >
            <div className="duo">
                <Card title={name} icon="plug" aside={<State kind={STATE_KIND[status.state]}>{t(`integrations.states.${status.state}`)}</State>} footer={mayEdit ? undefined : <span>{t('settings.read_only')}</span>}>
                    <div className="box">
                        <p className="note" style={{ margin: '0 0 16px' }}>{t(`integrations.about.${tab}`)}</p>
                        <ServiceForm key={tab} service={tab} values={values} hasSecret={hasSecret} locked={!mayEdit} />
                    </div>
                </Card>

                <Card title={t('integrations.test')} icon="shield">
                    <div className="box">
                        <p className="note" style={{ margin: 0 }}>{hasSecret ? t(`integrations.test_about.${tab}`, { email: me.email }) : t('integrations.test_first')}</p>
                        {hasSecret && (
                            <div className="reply">
                                {status.at ? (
                                    <>
                                        <small>{t(status.state === 'connected' ? `integrations.result.${tab}` : 'integrations.problem')}</small>
                                        {status.detail}
                                        <small style={{ margin: '8px 0 0' }}>{t('integrations.tested', { time: `${day(status.at)}, ${time(status.at)}` })}</small>
                                    </>
                                ) : (
                                    t('integrations.not_tested')
                                )}
                            </div>
                        )}
                        {hasSecret && mayEdit && (
                            <div className="row">
                                <button
                                    type="button"
                                    className="button"
                                    disabled={testing}
                                    onClick={() => router.post(`/admin/integrations/${tab}/test`, {}, { preserveScroll: true, onStart: () => setTesting(true), onFinish: () => setTesting(false) })}
                                >
                                    <Icon name="plug" />
                                    {t(testing ? 'integrations.testing' : 'integrations.test_now')}
                                </button>
                                <button type="button" className="button danger" onClick={() => setLeaving(true)}>
                                    {t('integrations.disconnect')}
                                </button>
                            </div>
                        )}
                    </div>
                </Card>
            </div>

            {leaving && (
                <Sheet title={t('integrations.disconnect')} onClose={() => setLeaving(false)}>
                    <p>{t('integrations.disconnect_confirm', { name })}</p>
                    <div className="row after">
                        <button type="button" className="button danger primary" onClick={() => router.delete(`/admin/integrations/${tab}`, { preserveScroll: true, preserveState: false })}>
                            {t('integrations.disconnect')}
                        </button>
                        <button type="button" className="button" onClick={() => setLeaving(false)}>
                            {t('common.cancel')}
                        </button>
                    </div>
                </Sheet>
            )}
        </Page>
    );
}

Integrations.layout = inShell;
