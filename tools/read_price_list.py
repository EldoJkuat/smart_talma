import json
import sys
from openpyxl import load_workbook


def normalize(value):
    if value is None:
        return None
    if isinstance(value, str):
        value = value.strip()
        return value if value != "" else None
    return value


def main():
    if len(sys.argv) < 2:
        raise SystemExit("Usage: read_price_list.py <workbook> [sheet_name]")

    workbook_path = sys.argv[1]
    sheet_name = sys.argv[2] if len(sys.argv) > 2 and sys.argv[2] else None

    workbook = load_workbook(workbook_path, data_only=True)
    worksheet = workbook[sheet_name] if sheet_name and sheet_name in workbook.sheetnames else workbook[workbook.sheetnames[0]]

    rows = []
    for row in worksheet.iter_rows(values_only=True):
        rows.append([normalize(cell) for cell in row])

    print(json.dumps({
        "sheet": worksheet.title,
        "rows": rows,
    }))


if __name__ == "__main__":
    main()
