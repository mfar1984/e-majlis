import { Link } from '@inertiajs/react';
import type { CSSProperties } from 'react';
import { inShell, Page } from '../layout';
import { useMe, useText } from '../lib';
import { money, OrderState, packageIcon, Tagged, useWhen } from '../sales';
import type { OrderRow } from '../sales';
import { Card, Icon, Pager, Search, Tabs } from '../ui';
import type { Paged } from '../ui';

const TABS = ['all', 'pending', 'paid', 'cancelled'] as const;

type Props = { tab: (typeof TABS)[number]; query: string; counts: Record<(typeof TABS)[number], number>; orders: Paged<OrderRow> };

export default function Orders({ tab, query, counts, orders }: Props) {
    const { t } = useText();
    const me = useMe();
    const when = useWhen();
    const params = (key: string) => new URLSearchParams({ tab: key, ...(query ? { q: query } : {}) });

    return (
        <Page
            title={t('modules.orders.name')}
            about={t('modules.orders.about')}
            action={
                <div className="row fit">
                    {me.may('special.export') && (
                        <a className="button" href={`/admin/orders/export?${params(tab)}`}>
                            <Icon name="down" />
                            {t('common.export')}
                        </a>
                    )}
                    {me.may('orders.add') && (
                        <Link className="button primary" href="/admin/orders/create">
                            <Icon name="plus" />
                            {t('orders.add')}
                        </Link>
                    )}
                </div>
            }
            tabs={<Tabs current={tab} items={TABS.map((key) => ({ key, label: t(`orders.tabs.${key}`), count: counts[key], href: `/admin/orders?${params(key)}` }))} />}
        >
            <Card className="fill" footer={<Pager page={orders} />}>
                <div className="tools">
                    <Search key={tab} url="/admin/orders" tab={tab} query={query} label={t('orders.search')} />
                </div>
                <div className="list" style={{ '--columns': '84px 1fr 1.4fr 1.3fr 1.2fr 80px 112px' } as CSSProperties}>
                    <div className="list-head">
                        <span>{t('orders.number')}</span>
                        <span>{t('orders.customer')}</span>
                        <span>{t('orders.event')}</span>
                        <span>{t('orders.package')}</span>
                        <span>{t('orders.time')}</span>
                        <span className="end">{t('orders.total')}</span>
                        <span>{t('common.status')}</span>
                    </div>
                    {orders.rows.map((order) => (
                        <Link key={order.id} className="list-row" href={`/admin/orders/${order.id}`}>
                            <span className="main"><span>{order.number}</span></span>
                            <span>{order.customer}</span>
                            <span className="quiet">{order.event}</span>
                            <span className="quiet"><Tagged icon={packageIcon(order.kind, order.plan)}>{order.package ?? ''}</Tagged></span>
                            <span className="quiet">{when(order.at)}</span>
                            <b className="end">{money(order.total)}</b>
                            <OrderState status={order.status} />
                        </Link>
                    ))}
                    {orders.rows.length === 0 && <p className="nil">{t(query ? 'common.no_match' : 'orders.none')}</p>}
                </div>
            </Card>
        </Page>
    );
}

Orders.layout = inShell;
