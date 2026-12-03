/**
 * A minimal ZIP writer for already-compressed images. Entries are stored without further compression (JPG, PNG and
 * WebP do not shrink in a ZIP), which keeps this small and fast. File names are written as UTF-8.
 */

const CRC_TABLE = (() => {
    const table = new Uint32Array(256);

    for (let n = 0; n < 256; n++) {
        let c = n;

        for (let k = 0; k < 8; k++) {
            c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1;
        }

        table[n] = c >>> 0;
    }

    return table;
})();

function crc32(bytes) {
    let crc = 0xffffffff;

    for (let i = 0; i < bytes.length; i++) {
        crc = CRC_TABLE[(crc ^ bytes[i]) & 0xff] ^ (crc >>> 8);
    }

    return (crc ^ 0xffffffff) >>> 0;
}

function dosDateTime(date) {
    return {
        time: (date.getHours() << 11) | (date.getMinutes() << 5) | Math.floor(date.getSeconds() / 2),
        date: ((Math.max(date.getFullYear(), 1980) - 1980) << 9) | ((date.getMonth() + 1) << 5) | date.getDate(),
    };
}

/** Makes every name in the archive unique: photo.jpg, photo-2.jpg, photo-3.jpg. */
export function uniqueNames(names) {
    const seen = new Map();

    return names.map((name) => {
        const key = name.toLowerCase();
        const count = (seen.get(key) ?? 0) + 1;
        seen.set(key, count);

        return count === 1 ? name : name.replace(/(\.[^.]+)?$/, (extension) => `-${count}${extension ?? ''}`);
    });
}

/**
 * @param {{ name: string, blob: Blob }[]} entries
 * @returns {Promise<Blob>}
 */
export async function createZip(entries) {
    const encoder = new TextEncoder();
    const { time, date } = dosDateTime(new Date());
    const parts = [];
    const central = [];
    let offset = 0;

    for (const entry of entries) {
        const data = new Uint8Array(await entry.blob.arrayBuffer());
        const name = encoder.encode(entry.name);
        const crc = crc32(data);

        const local = new DataView(new ArrayBuffer(30));
        local.setUint32(0, 0x04034b50, true);
        local.setUint16(4, 20, true);
        local.setUint16(6, 0x0800, true);
        local.setUint16(8, 0, true);
        local.setUint16(10, time, true);
        local.setUint16(12, date, true);
        local.setUint32(14, crc, true);
        local.setUint32(18, data.length, true);
        local.setUint32(22, data.length, true);
        local.setUint16(26, name.length, true);
        local.setUint16(28, 0, true);
        parts.push(local, name, data);

        const record = new DataView(new ArrayBuffer(46));
        record.setUint32(0, 0x02014b50, true);
        record.setUint16(4, 20, true);
        record.setUint16(6, 20, true);
        record.setUint16(8, 0x0800, true);
        record.setUint16(10, 0, true);
        record.setUint16(12, time, true);
        record.setUint16(14, date, true);
        record.setUint32(16, crc, true);
        record.setUint32(20, data.length, true);
        record.setUint32(24, data.length, true);
        record.setUint16(28, name.length, true);
        record.setUint32(42, offset, true);
        central.push(record, name);

        offset += 30 + name.length + data.length;
    }

    const centralSize = central.reduce((size, part) => size + part.byteLength, 0);
    const end = new DataView(new ArrayBuffer(22));
    end.setUint32(0, 0x06054b50, true);
    end.setUint16(8, entries.length, true);
    end.setUint16(10, entries.length, true);
    end.setUint32(12, centralSize, true);
    end.setUint32(16, offset, true);

    return new Blob([...parts, ...central, end], { type: 'application/zip' });
}
