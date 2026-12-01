/** Fuel at check-in is stored in eighths of the tank, like a car gauge: 0 = E … 8 = F. */
export const FUEL_STEPS = 8;

const gcd = (a: number, b: number): number => (b === 0 ? a : gcd(b, a % b));

/** "E", "1/8", "1/4", … "7/8", "F"; empty when not recorded. */
export function fuelLabel(level: number | null | undefined): string {
    if (level === null || level === undefined) {
        return '';
    }
    if (level <= 0) {
        return 'E';
    }
    if (level >= FUEL_STEPS) {
        return 'F';
    }

    const divisor = gcd(level, FUEL_STEPS);

    return `${level / divisor}/${FUEL_STEPS / divisor}`;
}
