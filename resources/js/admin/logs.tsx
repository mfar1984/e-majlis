import type { IconName } from './icons';
import { useText } from './lib';
import type { Change, LogRow } from './types';
import type { Tone } from './ui';

const EVENT_ICONS: Record<string, IconName> = {
    login: 'shield', login_failed: 'alert', login_suspended: 'alert', login_locked: 'lock', logout: 'out',
    password_changed: 'lock', password_reset: 'lock', link_created: 'link', invitation_accepted: 'check',
    role_created: 'grid', role_updated: 'grid', role_deleted: 'trash', role_changed: 'grid',
    staff_deleted: 'trash', staff_suspended: 'cross', logs_exported: 'down',
};

export const iconOf = (log: LogRow): IconName => EVENT_ICONS[log.event] ?? 'user';

export const toneOf = (log: LogRow): Tone => (log.status === 'bad' ? 'red' : '');

export function useLogText() {
    const { t } = useText();

    const actor = (log: LogRow) => log.actor ?? t(log.event.startsWith('login') ? 'logs.unknown' : 'logs.system');
    const sentence = (log: LogRow) => t(`logs.events.${log.event}`, { subject: log.subject ?? '' });

    const label = (field: string) => {
        if (!field.startsWith('permissions.')) return t(`logs.fields.${field}`);

        const module = field.slice('permissions.'.length);

        return module === 'special' ? t('logs.fields.special') : t(`modules.${module}.name`);
    };

    const value = (change: Change, side: 'old' | 'new') => {
        const content = change[side];

        if (Array.isArray(content)) {
            const names = content.map((item) => (change.field === 'permissions.special' ? t(`special.${item}.name`) : t(`actions.${item}`)));

            return names.join(', ') || t('logs.empty');
        }

        return content ?? '';
    };

    return { actor, sentence, label, value };
}
