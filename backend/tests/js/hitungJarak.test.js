import { describe, it } from 'node:test';
import assert from 'node:assert/strict';
import { hitungJarak } from '../../resources/js/cara-kerja-3d.js';

describe('hitungJarak (pembingkaian kamera murni)', () => {
    it('menghasilkan jarak positif dan terhingga untuk aspek desktop 2.7', () => {
        const jarak = hitungJarak({ radius: 5, fovDeg: 40, aspek: 2.7, margin: 1.15 });
        assert.ok(Number.isFinite(jarak), 'jarak harus terhingga');
        assert.ok(jarak > 0, 'jarak harus positif');
    });

    it('menghasilkan jarak positif dan terhingga untuk aspek layar sempit 1.0', () => {
        const jarak = hitungJarak({ radius: 5, fovDeg: 40, aspek: 1.0, margin: 1.15 });
        assert.ok(Number.isFinite(jarak), 'jarak harus terhingga');
        assert.ok(jarak > 0, 'jarak harus positif');
    });

    it('mengaplikasikan margin 1.15 secara default', () => {
        const tanpaMargin = hitungJarak({ radius: 5, fovDeg: 40, aspek: 1.0, margin: 1.0 });
        const denganMargin = hitungJarak({ radius: 5, fovDeg: 40, aspek: 1.0, margin: 1.15 });
        assert.ok(denganMargin > tanpaMargin);
        assert.ok(Math.abs(denganMargin / tanpaMargin - 1.15) < 1e-6);
    });

    it('jarak menurun saat radius menurun (monoton)', () => {
        const besar = hitungJarak({ radius: 10, fovDeg: 40, aspek: 2.7, margin: 1.15 });
        const kecil = hitungJarak({ radius: 1, fovDeg: 40, aspek: 2.7, margin: 1.15 });
        assert.ok(kecil < besar);
    });
});
