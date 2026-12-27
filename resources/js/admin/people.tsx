import { useText } from './lib';
import { Field, Select } from './ui';

export type NewCustomer = { name: string; email: string; phone: string; locale: string };
export type NewEvent = { name: string; type: string; date: string; time: string; venue: string };
export type EventType = { key: string; name: string; mood: string };

type Errors = Record<string, string | undefined>;

export function CustomerFields({ data, locales, errors, prefix = '', disabled, onChange }: { data: NewCustomer; locales: Record<string, string>; errors: Errors; prefix?: string; disabled?: boolean; onChange: (data: NewCustomer) => void }) {
    const { t } = useText();

    return (
        <div className="fields columns-2">
            <Field label={t('customers.name')} required maxLength={80} disabled={disabled} value={data.name} error={errors[`${prefix}name`]} onChange={(event) => onChange({ ...data, name: event.target.value })} />
            <Field label={t('customers.phone')} type="tel" disabled={disabled} placeholder="012-345 6789" value={data.phone} error={errors[`${prefix}phone`]} onChange={(event) => onChange({ ...data, phone: event.target.value })} />
            <Field label={t('customers.email')} type="email" disabled={disabled} hint={t('customers.email_hint')} value={data.email} error={errors[`${prefix}email`]} onChange={(event) => onChange({ ...data, email: event.target.value })} />
            <Select label={t('customers.locale')} value={data.locale} disabled={disabled} error={errors[`${prefix}locale`]} onChange={(value) => onChange({ ...data, locale: value })}>
                {Object.entries(locales).map(([key, name]) => <option key={key} value={key}>{name}</option>)}
            </Select>
        </div>
    );
}

export function EventFields({ data, types, errors, prefix = '', disabled, onChange }: { data: NewEvent; types: EventType[]; errors: Errors; prefix?: string; disabled?: boolean; onChange: (data: NewEvent) => void }) {
    const { t } = useText();

    return (
        <div className="fields columns-2">
            <Field label={t('events.name')} required maxLength={120} disabled={disabled} placeholder={t('events.name_example')} value={data.name} error={errors[`${prefix}name`]} onChange={(event) => onChange({ ...data, name: event.target.value })} />
            <Select label={t('events.type')} value={data.type} disabled={disabled} error={errors[`${prefix}type`]} onChange={(value) => onChange({ ...data, type: value })}>
                {types.map((type) => <option key={type.key} value={type.key}>{type.name}</option>)}
            </Select>
            <Field label={t('events.date')} type="date" disabled={disabled} value={data.date} error={errors[`${prefix}date`]} onChange={(event) => onChange({ ...data, date: event.target.value })} />
            <Field label={t('events.time')} type="time" disabled={disabled} value={data.time} error={errors[`${prefix}time`]} onChange={(event) => onChange({ ...data, time: event.target.value })} />
            <div className="whole">
                <Field label={t('events.venue')} maxLength={200} disabled={disabled} value={data.venue} error={errors[`${prefix}venue`]} onChange={(event) => onChange({ ...data, venue: event.target.value })} />
            </div>
        </div>
    );
}
