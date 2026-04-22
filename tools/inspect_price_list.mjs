import { FileBlob, SpreadsheetFile } from "@oai/artifact-tool";

const target = process.argv[2];

if (!target) {
  throw new Error("Usage: node inspect_price_list.mjs <xlsx-path>");
}

const blob = await FileBlob.load(target);
const workbook = await SpreadsheetFile.importXlsx(blob);
const summary = await workbook.inspect({
  kind: "workbook,sheet,table",
  maxChars: 5000,
  tableMaxRows: 12,
  tableMaxCols: 8,
  tableMaxCellChars: 120,
});

console.log(summary.ndjson);
