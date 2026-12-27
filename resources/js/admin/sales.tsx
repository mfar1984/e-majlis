import type { IconName } from './icons';
import { useText } from './lib';
import { Icon, State } from './ui';

/** Jumlah disimpan dalam sen. */
export const money = (sen: number) => `RM${(sen / 100).toLocaleString('en', { minimumFractionDigits: sen % 100 ? 2 : 0, maximumFractionDigits: 2 })}`;

/** 60123456789 menjadi 012-345 6789, dan nombor luar negara kekal dengan +. */
export const phoneText = (phone: string | null) => {
    if (!phone) return '';
    if (!phone.startsWith('60')) return `+${phone}`;

    const local = phone.slice(1);
    const area = /^0(1|8)/.test(local) ? 3 : 2;

    return `${local.slice(0, area)}-${local.slice(area, -4)} ${local.slice(-4)}`;
};

export type Contact = { id: number; name: string; email: string | null; phone: string | null; locale: string };
export type EventBrief = { id: number; name: string; type: string; mood: string; at: string | null; venue: string | null; thumb: string | null; plan: string | null; active: boolean };
export type OrderRow = { id: number; number: string; status: OrderStatus; customer: string; event: string; package: string | null; kind: string | null; plan: string | null; total: number; at: string };
export type OrderStatus = 'pending' | 'paid' | 'cancelled' | 'refunded';
export type PaymentStatus = 'pending' | 'done' | 'failed' | 'cancelled';
export type PaymentRow = {
    id: number; orderId: number; order: string; isRefund: boolean; provider: 'chip' | 'manual'; reference: string | null; status: PaymentStatus; amount: number;
    method: string | null; reason: string | null; detail: string | null; staff: string | null; isTest: boolean; at: string;
};

const ORDER_KIND = { pending: 'wait', paid: 'ok', cancelled: 'off', refunded: 'off' } as const;
const PAYMENT_KIND = { pending: 'wait', done: 'ok', failed: 'bad', cancelled: 'off' } as const;
const MOODS: Record<string, IconName> = { wedding: 'ring', engagement: 'ring', aqiqah: 'moon', graduation: 'cap', party: 'cake', corporate: 'build', gathering: 'glass' };

export const moodIcon = (mood: string): IconName => MOODS[mood] ?? 'cal';
export const packageIcon = (kind: string | null, plan: string | null): IconName => (plan === 'corporate' ? 'build' : kind === 'plan' ? 'cam' : kind === 'addon' ? 'plus' : 'card');

export function OrderState({ status }: { status: OrderStatus }) {
    const { t } = useText();

    return <State kind={ORDER_KIND[status]}>{t(`orders.status.${status}`)}</State>;
}

export function PaymentState({ payment }: { payment: PaymentRow }) {
    const { t } = useText();

    return <State kind={PAYMENT_KIND[payment.status]}>{t(`transactions.status.${payment.isRefund ? 'refund_' : ''}${payment.status}`)}</State>;
}

export const Tagged = ({ icon, children }: { icon: IconName; children: string }) => (
    <span className="tagged">
        <Icon name={icon} />
        <span>{children}</span>
    </span>
);

/** Kaedah CHIP tiba sebagai kod, contohnya fpx atau razer_tng. */
export function useMethod() {
    const { t } = useText();

    return (payment: PaymentRow) => {
        if (!payment.method) return payment.provider === 'chip' ? 'CHIP' : '';

        const name = t(`transactions.methods.${payment.method}`);

        return name.startsWith('transactions.') ? payment.method.replace(/_/g, ' ').toUpperCase() : name;
    };
}

export function useWhen() {
    const { t, format, dayKey, time } = useText();

    return (value: string) => {
        const today = new Date();
        const key = dayKey(value);
        const label = key === dayKey(today) ? t('common.today') : key === dayKey(new Date(today.getTime() - 86_400_000)) ? t('common.yesterday') : format(value, { day: 'numeric', month: 'short', year: key.slice(0, 4) === dayKey(today).slice(0, 4) ? undefined : 'numeric' });

        return `${label}, ${time(value)}`;
    };
}
