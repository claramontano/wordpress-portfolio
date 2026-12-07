/**
 * Receptor de leads de Volta en Google Sheets.
 *
 * 1. Crea una hoja de cálculo y abre Extensiones > Apps Script.
 * 2. Pega este código y cambia SECRET por el "Secreto compartido" del plugin.
 * 3. Implementar > Nueva implementación > Aplicación web
 *    (Ejecutar como: yo · Acceso: cualquier usuario).
 * 4. Copia la URL /exec en Leads Volta > Ajustes > URL del webhook.
 */

const SECRET = 'CAMBIA-ESTE-SECRETO';
const SHEET_NAME = 'Leads';
const HEADERS = ['ID', 'Fecha', 'Nombre', 'Email', 'Teléfono', 'Modelo', 'Web', 'Recibido'];

function doPost(e) {
  let data;
  try {
    data = JSON.parse(e.postData.contents);
  } catch (err) {
    return json_({ ok: false, error: 'JSON inválido' });
  }

  if (data.secret !== SECRET) {
    return json_({ ok: false, error: 'No autorizado' });
  }

  const lock = LockService.getScriptLock(); // Evita filas pisadas si llegan dos leads a la vez.
  lock.waitLock(10000);
  try {
    const sheet = getSheet_();
    // Idempotencia: si WordPress reintenta, no duplicamos la fila.
    const ids = sheet.getRange(2, 1, Math.max(sheet.getLastRow() - 1, 1), 1).getValues().flat();
    if (!ids.includes(data.id)) {
      sheet.appendRow([data.id, new Date(data.date), data.name, data.email, data.phone, data.model, data.site, new Date()]);
    }
  } finally {
    lock.releaseLock();
  }
  return json_({ ok: true });
}

function getSheet_() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = ss.getSheetByName(SHEET_NAME);
  if (!sheet) {
    sheet = ss.insertSheet(SHEET_NAME);
    sheet.appendRow(HEADERS);
    sheet.getRange(1, 1, 1, HEADERS.length).setFontWeight('bold').setBackground('#C6FF3D');
    sheet.setFrozenRows(1);
  }
  return sheet;
}

function json_(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}
