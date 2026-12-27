import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import type { IconName } from '../icons';
import { inShell, Page } from '../layout';
import { useText } from '../lib';
import { iconOf, toneOf, useLogText } from '../logs';
import type { LogRow } from '../types';
import { Avatar, Card, Chip, Icon, State } from '../ui';
import type { Tone } from '../ui';

type Day = { date: string; ok: number; bad: number };
type Step = { key: string; done: boolean; module: string };

type Props = {
    cards: { total: number; min: number | null; max: number | null; themes: number[]; themeNames: string[] };
    staff: { active: number; invited: number; suspended: number; recent: { id: number; name: string; role: string; seen: string }[] } | null;
    signins: Day[] | null;
    activity: LogRow[] | null;
    security: LogRow[] | null;
    setup: Step[] | null;
};

const sum = (values: number[]) => values.reduce((total, value) => total + value, 0);

function Kpi({ icon, tone, label, value, about, meter, href }: {
    icon: IconName;
    tone: Tone;
    label: string;
    value: ReactNode;
    about: string;
    meter: { size: number; tone: string }[];
    href?: string;
}) {
    const content = (
        <>
            <span>
                <Chip icon={icon} tone={tone} />
                {label}
            </span>
            <b>{value}</b>
            <small>{about}</small>
            <span className="meter" aria-hidden="true">
                {(sum(meter.map((part) => part.size)) ? meter : [{ size: 1, tone: '' }]).filter((part) => part.size > 0).map((part, index) => (
                    <i key={index} className={part.tone} style={{ flex: part.size }} />
                ))}
            </span>
        </>
    );

    return href ? (
        <Link className="card kpi" href={href}>
            {content}
        </Link>
    ) : (
        <div className="card kpi">{content}</div>
    );
}

function Signins({ days }: { days: Day[] }) {
    const { t, format } = useText();
    const highest = Math.max(4, ...days.map((day) => Math.max(day.ok, day.bad)));
    const top = Math.ceil(highest / 4) * 4;

    return (
        <Card
            title={t('overview.signins')}
            icon="chart"
            aside={
                <span className="legend">
                    <span><i className="ok-fill" />{t('overview.ok')}</span>
                    <span><i className="bad-fill" />{t('overview.bad')}</span>
                </span>
            }
        >
            <div className="plot">
                <div className="grid" aria-hidden="true">
                    {[4, 3, 2, 1, 0].map((step) => (
                        <span key={step} style={{ bottom: `${step * 25}%` }}>{(top / 4) * step}</span>
                    ))}
                </div>
                <div className="columns">
                    {days.map((day) => {
                        const name = format(`${day.date}T12:00:00+08:00`, { day: 'numeric', month: 'long' });
                        const words = [`${t('overview.ok')} ${day.ok}`, `${t('overview.bad')} ${day.bad}`];

                        return (
                            <div key={day.date} className="column" tabIndex={0} role="img" aria-label={`${name}: ${words.join(', ')}`}>
                                <i className="ok-fill" data-zero={!day.ok} style={{ height: `${(day.ok / top) * 100}%` }} />
                                <i className="bad-fill" data-zero={!day.bad} style={{ height: `${(day.bad / top) * 100}%` }} />
                                <span>{Number(day.date.slice(8))}</span>
                                <div className="tip">
                                    <b>{name}</b>
                                    {words.map((word) => <em key={word}>{word}</em>)}
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        </Card>
    );
}

function LogCard({ title, icon, logs, href }: { title: string; icon: IconName; logs: LogRow[]; href: string }) {
    const { t, ago } = useText();
    const { actor, sentence } = useLogText();

    return (
        <Card title={title} icon={icon} aside={<Link className="link" href={href}>{t('common.view_all')}</Link>}>
            {logs.length ? (
                <div className="lines">
                    {logs.map((log) => (
                        <div key={log.id}>
                            <Chip icon={iconOf(log)} tone={toneOf(log)} />
                            <span className="words">
                                <b>{actor(log)}</b>
                                <small>{sentence(log)}</small>
                            </span>
                            <time dateTime={log.at}>{ago(log.at)}</time>
                        </div>
                    ))}
                </div>
            ) : (
                <p className="nil">{t('overview.no_activity')}</p>
            )}
        </Card>
    );
}

export default function Overview({ cards, staff, signins, activity, security, setup }: Props) {
    const { t, format } = useText();
    const failed = signins ? sum(signins.map((day) => day.bad)) : 0;
    const done = setup?.filter((step) => step.done).length ?? 0;

    return (
        <Page title={t('modules.overview.name')} about={format(new Date(), { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}>
            <div className="kpis">
                <Kpi icon="card" tone="accent" label={t('overview.cards')} value={cards.total} about={cards.total ? t('overview.cards_about', { min: cards.min ?? 0, max: cards.max ?? 0 }) : t('common.nothing')} meter={cards.themes.map((size, index) => ({ size, tone: `a${(index % 3) + 1}` }))} />
                {staff && (
                    <Kpi icon="users" tone="blue" label={t('overview.staff')} value={staff.active} about={t('overview.staff_about', { invited: staff.invited, suspended: staff.suspended })} href="/admin/users" meter={[{ size: staff.active, tone: 'green' }, { size: staff.invited, tone: 'warn' }, { size: staff.suspended, tone: 'red' }]} />
                )}
                {signins && (
                    <Kpi icon="shield" tone={failed ? 'red' : 'green'} label={t('overview.failed')} value={failed} about={t(failed ? 'overview.failed_about' : 'overview.failed_none')} href="/admin/logs?tab=security" meter={[{ size: sum(signins.map((day) => day.ok)), tone: 'green' }, { size: failed, tone: 'red' }]} />
                )}
                {setup && (
                    <Kpi icon="tick" tone="green" label={t('overview.setup')} value={`${Math.round((done / setup.length) * 100)}%`} about={t('overview.setup_about', { done, total: setup.length })} meter={[{ size: done, tone: 'green' }, { size: setup.length - done, tone: '' }]} />
                )}
            </div>

            {(signins || setup || staff) && (
                <div className="dash wide">
                    {signins && <Signins days={signins} />}
                    {setup && (
                        <Card title={t('overview.checklist')} icon="tick">
                            <div className="lines">
                                {setup.map((step) => (
                                    <Link key={step.key} href={`/admin/${step.module}`}>
                                        <span className="words">
                                            <b>{t(`overview.steps.${step.key}.name`)}</b>
                                            {!step.done && <small>{t(`overview.steps.${step.key}.todo`)}</small>}
                                        </span>
                                        {step.done && <State kind="ok">{t('overview.done')}</State>}
                                        {!step.done && <Icon name="go" />}
                                    </Link>
                                ))}
                            </div>
                        </Card>
                    )}
                    {activity && <LogCard title={t('overview.activity')} icon="pen" logs={activity} href="/admin/logs" />}
                    {staff && (
                        <Card title={t('overview.online')} icon="user" aside={<Link className="link" href="/admin/users">{t('common.view_all')}</Link>}>
                            <Recent people={staff.recent} />
                        </Card>
                    )}
                    {security && <LogCard title={t('overview.security')} icon="shield" logs={security} href="/admin/logs?tab=security" />}
                </div>
            )}

            {!signins && !staff && !setup && (
                <Card className="fill">
                    <div className="soon" style={{ flex: 1 }}>
                        <Chip icon="home" tone="accent" />
                        <p>{t('overview.welcome')}</p>
                    </div>
                </Card>
            )}

            <p className="note">{t('overview.sales_note')}</p>
        </Page>
    );
}

function Recent({ people }: { people: NonNullable<Props['staff']>['recent'] }) {
    const { ago } = useText();

    return (
        <div className="lines">
            {people.map((person) => (
                <div key={person.id}>
                    <Avatar name={person.name} />
                    <span className="words">
                        <b>{person.name}</b>
                        <small>{person.role}</small>
                    </span>
                    <time dateTime={person.seen}>{ago(person.seen)}</time>
                </div>
            ))}
        </div>
    );
}

Overview.layout = inShell;
