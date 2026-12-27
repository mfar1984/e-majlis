import { useEffect, useRef, useState } from 'react';
import type { KeyboardEvent, PointerEvent, ReactNode } from 'react';
import { useText } from './lib';
import { Card, Field, Icon, Select, Switch } from './ui';

/* Ukuran kanvas mesti sama dengan App\Support\FloorItems. */
const WIDTH = 1200;
const HEIGHT = 860;
const STEP = 10;

export type Shape = 'round' | 'square' | 'long';
export type Table = { id: string; kind: 'table'; shape: Shape; label: string; seats: number; role: 'guest' | 'vip' | 'main'; x: number; y: number; turn: number; reserved?: boolean };
export type Marker = { id: string; kind: 'marker'; what: string; x: number; y: number; turn: number };
export type FloorItem = Table | Marker;
export type FloorDefaults = { round_seats: number; square_seats: number; long_seats: number; markers: string[]; seat_numbers: boolean; lock_reserved: boolean };

export const SHAPES: Shape[] = ['round', 'square', 'long'];
const ROLES = ['guest', 'vip', 'main'] as const;
const MARKER_SIZE: Record<string, [number, number]> = { pelamin: [220, 52], stage: [200, 60], buffet: [180, 36], entrance: [110, 32] };

/** Badan meja tanpa kerusinya, sebelum diputar. */
function bodyOf(item: FloorItem): [number, number] {
    if (item.kind === 'marker') return MARKER_SIZE[item.what] ?? [80, 36];

    const side = Math.ceil(item.seats / 2);

    if (item.shape === 'round') return [Math.max(56, item.seats * 6), Math.max(56, item.seats * 6)];
    if (item.shape === 'square') return [Math.max(56, Math.ceil(item.seats / 4) * 24), Math.max(56, Math.ceil(item.seats / 4) * 24)];

    return [Math.max(70, side * 21), 42];
}

/** Ruang yang diambil pada pelan, termasuk kerusi dan putaran. */
function spaceOf(item: FloorItem): [number, number] {
    const [width, height] = bodyOf(item).map((size) => size + (item.kind === 'table' ? 30 : 0));

    return item.turn ? [height, width] : [width, height];
}

const clash = (a: FloorItem, b: FloorItem, gap = 0) => {
    const [aw, ah] = spaceOf(a);
    const [bw, bh] = spaceOf(b);

    if (a.kind === 'table' && b.kind === 'table' && a.shape === 'round' && b.shape === 'round') return Math.hypot(a.x - b.x, a.y - b.y) < (aw + bw) / 2 + gap;

    return Math.abs(a.x - b.x) < (aw + bw) / 2 + gap && Math.abs(a.y - b.y) < (ah + bh) / 2 + gap;
};

const clamp = <Item extends FloorItem>(item: Item): Item => {
    const [width, height] = spaceOf(item);
    const fit = (value: number, size: number, limit: number) => Math.round(Math.min(Math.max(value, size / 2), limit - size / 2));

    return { ...item, x: fit(item.x, width, WIDTH), y: fit(item.y, height, HEIGHT) };
};

/** Tempat kosong pertama dari atas ke bawah: pada barisan yang kemas dahulu, kemudian di mana-mana celah. Null jika pelan sudah penuh. */
function place<Item extends FloorItem>(item: Item, others: FloorItem[]): Item | null {
    const [width, height] = spaceOf(item);

    const scan = (stepX: number, stepY: number) => {
        const columns = Math.floor((WIDTH - width - 2 * STEP) / stepX);
        const left = Math.round((WIDTH - columns * stepX) / 2);

        for (let y = height / 2 + 2 * STEP; y <= HEIGHT - height / 2; y += stepY) {
            for (let column = 0; column <= columns; column++) {
                const spot = { ...item, x: left + column * stepX, y: Math.round(y) };

                if (!others.some((other) => clash(spot, other, 8))) return spot;
            }
        }

        return null;
    };

    return scan(Math.ceil((width + 24) / STEP) * STEP, Math.ceil((height + 16) / STEP) * STEP) ?? scan(STEP, STEP);
}

const newId = (items: FloorItem[], letter: string) => {
    for (let n = 1; ; n++) if (!items.some((item) => item.id === letter + n)) return letter + n;
};

function newLabel(items: FloorItem[], prefix: string) {
    const used = new Set(items.map((item) => (item.kind === 'table' ? item.label.toLowerCase() : '')));

    for (let n = 1; ; n++) if (!used.has(`${prefix}${n}`.toLowerCase())) return `${prefix}${n}`;
}

function Seats({ table, taken }: { table: Table; taken: number }) {
    const [width, height] = bodyOf(table);
    const spots: [number, number][] = [];

    if (table.shape === 'round') {
        for (let i = 0; i < table.seats; i++) {
            const angle = (i / table.seats) * Math.PI * 2 - Math.PI / 2;
            spots.push([Math.cos(angle) * (width / 2 + 9), Math.sin(angle) * (width / 2 + 9)]);
        }
    } else {
        // Segi empat berkerusi pada empat sisi, meja panjang pada dua sisi sahaja.
        const sides = table.shape === 'square' ? 4 : 2;

        for (let side = 0; side < sides; side++) {
            const count = Math.floor(table.seats / sides) + (side < table.seats % sides ? 1 : 0);

            for (let i = 0; i < count; i++) {
                const along = ((i + 0.5) / count - 0.5) * (side < 2 ? width : height);
                const out = (side < 2 ? height : width) / 2 + 9;
                const sign = side % 2 ? 1 : -1;
                spots.push(side < 2 ? [along, out * sign] : [out * sign, along]);
            }
        }
    }

    return spots.map(([x, y], i) => <circle key={i} className={i < taken ? 'seat taken' : 'seat'} cx={x} cy={y} r="6" />);
}

export function Shape({ item, bare, taken }: { item: FloorItem; bare?: boolean; taken?: number }) {
    const { t } = useText();
    const [width, height] = bodyOf(item);

    if (item.kind === 'marker') {
        return (
            <>
                <rect className="marker" transform={`rotate(${item.turn})`} x={-width / 2} y={-height / 2} width={width} height={height} rx="5" />
                <text transform={`rotate(${item.turn ? -90 : 0})`} dy="6">{t(`halls.marker.${item.what}`)}</text>
            </>
        );
    }

    const note = item.reserved ? t('events.reserved') : taken === undefined ? item.seats : `${taken}/${item.seats}`;
    const look = `top ${item.role} ${item.reserved ? 'reserved' : taken && taken >= item.seats ? 'full' : ''}`;

    return (
        <>
            <g transform={`rotate(${item.turn})`}>
                <Seats table={item} taken={taken ?? 0} />
                {item.shape === 'round' ? <circle className={look} r={width / 2} /> : <rect className={look} x={-width / 2} y={-height / 2} width={width} height={height} rx="5" />}
            </g>
            {!bare && (
                <>
                    <text className={look.replace('top', 'name')} dy={item.shape === 'long' && !item.turn ? 6 : 0}>{item.label}{item.shape === 'long' && !item.turn && `  ${note}`}</text>
                    {(item.shape !== 'long' || item.turn !== 0) && <text className={look.replace('top', 'number')} dy="19">{note}</text>}
                </>
            )}
        </>
    );
}

/** Lakaran kecil untuk senarai. */
export const FloorSketch = ({ items, box = `0 0 ${WIDTH} ${HEIGHT}` }: { items: FloorItem[]; box?: string }) => (
    <svg className="floor sketch" viewBox={box} aria-hidden="true">
        {items.map((item) => (
            <g key={item.id} transform={`translate(${item.x} ${item.y})`}>
                <Shape item={item} bare />
            </g>
        ))}
    </svg>
);

/** Untuk majlis sebenar: tetamu di setiap meja, dan keluarga yang sedang dipilih untuk didudukkan. */
export type Seating = { taken: Record<string, number>; picked: { pax: number } | null; onSeat: (table: Table) => void; panel: (table: Table) => ReactNode };

type EditorProps = { items: FloorItem[]; defaults: FloorDefaults; locked: boolean; error?: string; seating?: Seating; aside?: ReactNode; onChange: (items: FloorItem[]) => void; children?: ReactNode };

export function FloorEditor({ items, defaults, locked, error, seating, aside, onChange, children }: EditorProps) {
    const { t } = useText();
    const [chosen, setChosen] = useState<string | null>(null);
    const [past, setPast] = useState<FloorItem[][]>([]);
    const [shape, setShape] = useState<Shape>('round');
    const [count, setCount] = useState('1');
    const [seats, setSeats] = useState(String(defaults.round_seats));
    const [full, setFull] = useState(false);
    const svg = useRef<SVGSVGElement>(null);
    const held = useRef<{ id: string; dx: number; dy: number; before: FloorItem[]; moved: boolean } | null>(null);
    const selected = items.find((item) => item.id === chosen) ?? null;
    const tables = items.filter((item) => item.kind === 'table');
    const clashing = new Set(items.flatMap((a, i) => items.slice(i + 1).filter((b) => clash(a, b)).flatMap((b) => [a.id, b.id])));

    const remember = (state: FloorItem[]) => setPast((list) => [...list.slice(-39), state]);

    const change = (next: FloorItem[]) => {
        remember(items);
        setFull(false);
        onChange(next);
    };

    const patch = (changes: Partial<Table> & Partial<Marker>) => {
        if (selected) change(items.map((item) => (item.id === selected.id ? clamp({ ...item, ...changes } as FloorItem) : item)));
    };

    const add = (makers: ((list: FloorItem[]) => FloorItem)[]) => {
        const next = [...items];

        for (const make of makers) {
            const spot = place(make(next), next);

            if (!spot) break;
            next.push(spot);
        }

        if (next.length > items.length) {
            change(next);
            setChosen(next[next.length - 1].id);
        }

        setFull(next.length < items.length + makers.length);
    };

    const addTables = () => add(Array.from({ length: Math.min(60, Math.max(1, Number(count) || 1)) }, () => (list) => ({
        id: newId(list, 'm'), kind: 'table', shape, label: newLabel(list, 'M'), seats: Math.min(30, Math.max(1, Number(seats) || 1)), role: 'guest', x: 0, y: 0, turn: 0,
    })));

    const duplicate = () => {
        if (selected) add([(list) => (selected.kind === 'table' ? { ...selected, id: newId(list, 'm'), label: newLabel(list, selected.label.replace(/\d+$/, '') || 'M') } : { ...selected, id: newId(list, 'k') })]);
    };

    const remove = () => {
        if (!selected) return;

        change(items.filter((item) => item.id !== selected.id));
        setChosen(null);
    };

    const undo = () => {
        const last = past[past.length - 1];

        if (!last) return;

        setPast(past.slice(0, -1));
        setFull(false);
        onChange(last);
    };

    const point = (event: PointerEvent) => new DOMPoint(event.clientX, event.clientY).matrixTransform(svg.current!.getScreenCTM()!.inverse());

    const free = (item: FloorItem) => Boolean(seating?.picked && item.kind === 'table' && !item.reserved && item.seats - (seating.taken[item.id] ?? 0) >= seating.picked.pax);

    // Apabila satu keluarga dipilih, ketikan pada meja mendudukkan mereka dan bukan menggerakkan meja.
    const seat = (item: FloorItem) => {
        if (!seating?.picked || item.kind !== 'table') return false;

        setChosen(item.id);
        seating.onSeat(item);

        return true;
    };

    const grab = (event: PointerEvent<SVGGElement>, item: FloorItem) => {
        if (!locked && seat(item)) return;

        setChosen(item.id);
        if (locked || event.button !== 0) return;

        const at = point(event);
        event.currentTarget.setPointerCapture(event.pointerId);
        held.current = { id: item.id, dx: at.x - item.x, dy: at.y - item.y, before: items, moved: false };
    };

    const drag = (event: PointerEvent) => {
        const grip = held.current;

        if (!grip) return;

        const at = point(event);
        const snap = (value: number) => Math.round(value / STEP) * STEP;
        const next = items.map((item) => (item.id === grip.id ? clamp({ ...item, x: snap(at.x - grip.dx), y: snap(at.y - grip.dy) }) : item));
        const [now, then] = [next, items].map((list) => list.find((item) => item.id === grip.id)!);

        if (now.x === then.x && now.y === then.y) return;

        grip.moved = true;
        onChange(next);
    };

    // Satu seretan ialah satu langkah untuk dibuat asal.
    const drop = () => {
        if (held.current?.moved) remember(held.current.before);
        held.current = null;
    };

    const keys = (event: KeyboardEvent, item: FloorItem) => {
        const move = ({ ArrowLeft: [-STEP, 0], ArrowRight: [STEP, 0], ArrowUp: [0, -STEP], ArrowDown: [0, STEP] } as Record<string, [number, number]>)[event.key];

        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            if (locked || !seat(item)) setChosen(item.id);
        } else if (!locked && move) {
            event.preventDefault();
            setChosen(item.id);
            change(items.map((other) => (other.id === item.id ? clamp({ ...other, x: other.x + move[0], y: other.y + move[1] }) : other)));
        } else if (!locked && (event.key === 'Delete' || event.key === 'Backspace')) {
            event.preventDefault();
            change(items.filter((other) => other.id !== item.id));
            setChosen(null);
        }
    };

    useEffect(() => setSeats(String(defaults[`${shape}_seats`])), [shape, defaults]);

    return (
        <div className="seating">
            <Card
                className="sticky"
                title={t('halls.plan')}
                icon="plan"
                aside={!locked && (
                    <span className="row">
                        {aside}
                        <button type="button" className="button" disabled={past.length === 0} onClick={undo}>
                            <Icon name="undo" />
                            {t('halls.undo')}
                        </button>
                    </span>
                )}
                footer={
                    <>
                        <span>
                            {t('halls.summary', { tables: tables.length, seats: tables.reduce((sum, item) => sum + (item.kind === 'table' ? item.seats : 0), 0) })}
                            {seating && `, ${t('events.taken', { n: Object.values(seating.taken).reduce((sum, count) => sum + count, 0) })}`}
                        </span>
                        {full ? <b className="error">{t('halls.full')}</b> : clashing.size > 0 ? <b className="error">{t('halls.overlap')}</b> : !locked && <span className="wide">{t('halls.plan_hint')}</span>}
                    </>
                }
            >
                {error && <p className="error" style={{ margin: 0, padding: '10px 16px' }}>{error}</p>}
                <div className="floor-scroll">
                    <svg ref={svg} className="floor" viewBox={`0 0 ${WIDTH} ${HEIGHT}`} role="group" aria-label={t('halls.plan')}>
                        <defs>
                            <pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse">
                                <circle cx="1" cy="1" r="1" fill="#dcdce0" />
                            </pattern>
                        </defs>
                        <rect width={WIDTH} height={HEIGHT} fill="url(#dots)" onPointerDown={() => setChosen(null)} />
                        {items.map((item) => (
                            <g
                                key={item.id}
                                className={`item ${item.id === chosen ? 'on' : ''} ${clashing.has(item.id) ? 'clash' : ''} ${free(item) ? 'free' : ''}`}
                                transform={`translate(${item.x} ${item.y})`}
                                tabIndex={0}
                                role="button"
                                aria-pressed={item.id === chosen}
                                aria-label={item.kind === 'table' ? `${t('halls.table_title', { name: item.label })}, ${seating ? `${seating.taken[item.id] ?? 0}/` : ''}${item.seats}` : t(`halls.marker.${item.what}`)}
                                onPointerDown={(event) => grab(event, item)}
                                onPointerMove={drag}
                                onPointerUp={drop}
                                onPointerCancel={drop}
                                onKeyDown={(event) => keys(event, item)}
                            >
                                <Shape item={item} taken={seating && (seating.taken[item.id] ?? 0)} />
                            </g>
                        ))}
                    </svg>
                </div>
            </Card>

            <div className="stack">
                {children}
                {!locked && (
                    <>
                        <Card title={selected?.kind === 'table' ? t('halls.table_title', { name: selected.label }) : selected ? t(`halls.marker.${selected.what}`) : t('halls.selected')} icon="pen">
                            <div className="box">
                                {!selected && <p className="note" style={{ margin: 0 }}>{t('halls.select_hint')}</p>}
                                {selected && (
                                    <div className="fields">
                                        {selected.kind === 'table' && (
                                            <>
                                                <Field label={t('halls.label')} maxLength={12} value={selected.label} onChange={(event) => patch({ label: event.target.value })} />
                                                <div className="stepper">
                                                    <span>{t('halls.seats')}</span>
                                                    <button type="button" className="button" aria-label={t('halls.fewer')} disabled={selected.seats <= 1} onClick={() => patch({ seats: selected.seats - 1 })}><Icon name="minus" /></button>
                                                    <b aria-live="polite">{selected.seats}</b>
                                                    <button type="button" className="button" aria-label={t('halls.more')} disabled={selected.seats >= 30} onClick={() => patch({ seats: selected.seats + 1 })}><Icon name="plus" /></button>
                                                </div>
                                                <div className="even">
                                                    <Select label={t('halls.shape')} value={selected.shape} onChange={(value) => patch({ shape: value as Shape })}>
                                                        {SHAPES.map((key) => <option key={key} value={key}>{t(`halls.shapes.${key}`)}</option>)}
                                                    </Select>
                                                    <Select label={t('halls.role')} value={selected.role} onChange={(value) => patch({ role: value as Table['role'] })}>
                                                        {ROLES.map((key) => <option key={key} value={key}>{t(`halls.roles.${key}`)}</option>)}
                                                    </Select>
                                                </div>
                                                {seating && (
                                                    <Switch label={t('events.reserve')} about={t('events.reserve_about')} checked={Boolean(selected.reserved)} onChange={(on) => patch({ reserved: on })} />
                                                )}
                                                {seating?.panel(selected)}
                                            </>
                                        )}
                                        <div className="row">
                                            {(selected.kind === 'marker' || selected.shape === 'long') && (
                                                <button type="button" className="button" onClick={() => patch({ turn: selected.turn ? 0 : 90 })}>
                                                    <Icon name="turn" />
                                                    {t('halls.turn')}
                                                </button>
                                            )}
                                            <button type="button" className="button" onClick={duplicate}>
                                                <Icon name="copy" />
                                                {t('halls.duplicate')}
                                            </button>
                                            <button type="button" className="button danger" onClick={remove}>
                                                <Icon name="trash" />
                                                {t('halls.remove')}
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </Card>

                        <Card title={t('halls.add_tables')} icon="plus">
                            <div className="box fields">
                                <Select label={t('halls.shape')} value={shape} onChange={(value) => setShape(value as Shape)}>
                                    {SHAPES.map((key) => <option key={key} value={key}>{t(`halls.shapes.${key}`)}</option>)}
                                </Select>
                                <div className="even">
                                    <Field label={t('halls.how_many')} type="number" min={1} max={60} value={count} onChange={(event) => setCount(event.target.value)} />
                                    <Field label={t('halls.seats_each')} type="number" min={1} max={30} value={seats} onChange={(event) => setSeats(event.target.value)} />
                                </div>
                                <div className="row">
                                    <button type="button" className="button" onClick={addTables}>
                                        <Icon name="plus" />
                                        {t('halls.add_tables')}
                                    </button>
                                </div>
                                <div className="bundle" role="group" aria-label={t('halls.add_marker')}>
                                    {t('halls.add_marker')}
                                    <div className="row" style={{ marginTop: 8 }}>
                                        {defaults.markers.map((what) => (
                                            <button key={what} type="button" className="button" onClick={() => add([(list) => ({ id: newId(list, 'k'), kind: 'marker', what, x: 0, y: 0, turn: 0 })])}>
                                                {t(`halls.marker.${what}`)}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        </Card>
                    </>
                )}
            </div>
        </div>
    );
}
