import { Link } from '@inertiajs/react';
import { useEffect, useId, useRef, useState, useSyncExternalStore } from 'react';
import type { InputHTMLAttributes, ReactNode } from 'react';
import { ICONS } from './icons';
import type { IconName } from './icons';
import { useText } from './lib';

export function Icon({ name }: { name: IconName }) {
    return (
        <svg className="icon" viewBox="0 0 20 20" aria-hidden="true">
            <path d={ICONS[name]} />
        </svg>
    );
}

export function Logo() {
    return (
        <svg viewBox="0 0 28 28" fill="none" stroke="currentColor" strokeWidth="2.6" strokeLinecap="round" aria-hidden="true">
            <path d="M3 9V6a3 3 0 0 1 3-3h3M19 3h3a3 3 0 0 1 3 3v3M25 19v3a3 3 0 0 1-3 3h-3M9 25H6a3 3 0 0 1-3-3v-3" />
            <circle cx="14" cy="14" r="4.6" fill="var(--side-icon)" stroke="none" />
        </svg>
    );
}

export type Tone = 'accent' | 'warn' | 'blue' | 'green' | 'red' | '';

export const Chip = ({ icon, tone = '' }: { icon: IconName; tone?: Tone }) => (
    <span className={`chip ${tone}`}>
        <Icon name={icon} />
    </span>
);

export const Avatar = ({ name }: { name: string }) => (
    <span className="avatar" aria-hidden="true">
        {name.trim().charAt(0).toUpperCase()}
    </span>
);

const STATE_ICONS = { ok: 'check', wait: 'log', bad: 'alert', lock: 'lock', off: 'cross' } as const;

export const State = ({ kind, children }: { kind: keyof typeof STATE_ICONS; children: ReactNode }) => (
    <span className={`state ${kind}`}>
        <Icon name={STATE_ICONS[kind]} />
        {children}
    </span>
);

export function Card({ title, icon, aside, footer, className = '', children }: {
    title?: string;
    icon?: IconName;
    aside?: ReactNode;
    footer?: ReactNode;
    className?: string;
    children: ReactNode;
}) {
    return (
        <section className={`card ${className}`}>
            {title && (
                <header>
                    <h2>
                        {icon && <Icon name={icon} />}
                        {title}
                    </h2>
                    {aside}
                </header>
            )}
            {children}
            {footer && <footer>{footer}</footer>}
        </section>
    );
}

type FieldProps = { label: string; error?: string; hint?: string } & InputHTMLAttributes<HTMLInputElement>;

export function Field({ label, error, hint, type, ...input }: FieldProps) {
    const { t } = useText();
    const id = useId();
    const [shown, setShown] = useState(false);
    const describedBy = error ? `${id}-error` : hint ? `${id}-hint` : undefined;
    const control = (
        <input id={id} type={type === 'password' && shown ? 'text' : (type ?? 'text')} aria-invalid={Boolean(error)} aria-describedby={describedBy} {...input} />
    );

    return (
        <div className="field">
            <label htmlFor={id}>{label}</label>
            {type === 'password' ? (
                <span className="secret">
                    {control}
                    <button type="button" aria-label={t(shown ? 'login.hide' : 'login.show')} aria-pressed={shown} onClick={() => setShown(!shown)}>
                        <Icon name="eye" />
                    </button>
                </span>
            ) : (
                control
            )}
            {error ? <p className="error" id={`${id}-error`}>{error}</p> : hint && <small id={`${id}-hint`}>{hint}</small>}
        </div>
    );
}

export function Select({ label, error, value, onChange, children, disabled }: {
    label: string;
    error?: string;
    value: string | number;
    onChange: (value: string) => void;
    children: ReactNode;
    disabled?: boolean;
}) {
    const id = useId();

    return (
        <div className="field">
            <label htmlFor={id}>{label}</label>
            <select id={id} value={value} disabled={disabled} aria-invalid={Boolean(error)} onChange={(event) => onChange(event.target.value)}>
                {children}
            </select>
            {error && <p className="error">{error}</p>}
        </div>
    );
}

export function TextArea({ label, error, value, onChange, disabled }: { label: string; error?: string; value: string; onChange: (value: string) => void; disabled?: boolean }) {
    const id = useId();

    return (
        <div className="field">
            <label htmlFor={id}>{label}</label>
            <textarea id={id} rows={3} value={value} disabled={disabled} aria-invalid={Boolean(error)} onChange={(event) => onChange(event.target.value)} />
            {error && <p className="error">{error}</p>}
        </div>
    );
}

export function Switch({ label, about, checked, disabled, onChange }: { label: string; about?: string; checked: boolean; disabled?: boolean; onChange: (on: boolean) => void }) {
    return (
        <label className="switch">
            <span>
                <b>{label}</b>
                {about && <small>{about}</small>}
            </span>
            <input type="checkbox" role="switch" checked={checked} disabled={disabled} onChange={(event) => onChange(event.target.checked)} />
        </label>
    );
}

/** Panel tepi di komputer, helaian bawah di telefon. Esc dan klik di luar menutupnya. */
export function Sheet({ title, onClose, children }: { title: string; onClose: () => void; children: ReactNode }) {
    const { t } = useText();
    const ref = useRef<HTMLDialogElement>(null);
    const id = useId();

    useEffect(() => {
        const dialog = ref.current;

        if (dialog && !dialog.open) dialog.showModal();

        return () => dialog?.close();
    }, []);

    return (
        <dialog
            ref={ref}
            aria-labelledby={id}
            onCancel={(event) => {
                event.preventDefault();
                onClose();
            }}
            onMouseDown={(event) => {
                const box = event.currentTarget.getBoundingClientRect();
                const outside = event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;

                if (event.target === event.currentTarget && outside) onClose();
            }}
        >
            <h2 id={id}>{title}</h2>
            {children}
            <button type="button" className="icon-button" aria-label={t('common.close')} onClick={onClose}>
                <Icon name="x" />
            </button>
        </dialog>
    );
}

export function Tabs({ items, current }: { items: { key: string; label: string; href: string; count?: number; mark?: ReactNode }[]; current: string }) {
    return (
        <nav className="tabs">
            {items.map((item) => (
                <Link key={item.key} href={item.href} preserveScroll aria-current={item.key === current ? 'page' : undefined}>
                    {item.mark}
                    {item.label}
                    {item.count !== undefined && <i>{item.count}</i>}
                </Link>
            ))}
        </nav>
    );
}

/* Makluman ringkas. Disimpan di luar React supaya peristiwa Inertia boleh memaparkannya. */
let toast: { key: string; id: number } | null = null;
let timer: ReturnType<typeof setTimeout> | undefined;
const listeners = new Set<() => void>();

function setToast(next: typeof toast) {
    toast = next;
    listeners.forEach((listener) => listener());
}

export function showToast(key: string) {
    clearTimeout(timer);
    setToast({ key, id: Date.now() });
    timer = setTimeout(() => setToast(null), 3200);
}

export function Toast() {
    const { t } = useText();
    const current = useSyncExternalStore(
        (listener) => {
            listeners.add(listener);

            return () => listeners.delete(listener);
        },
        () => toast,
    );

    return (
        <div role="status">
            {current && (
                <p className="toast" key={current.id}>
                    {t(current.key)}
                </p>
            )}
        </div>
    );
}
