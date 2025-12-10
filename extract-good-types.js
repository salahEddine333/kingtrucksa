import XLSX from 'xlsx';
import fs from 'fs';
import path from 'path';

// Read the Excel file
const filePath = 'C:/Users/Salah eddine/Desktop/good_types.xlsx';

if (!fs.existsSync(filePath)) {
    console.error('Excel file not found. Please make sure good_types.xlsx is in the project root.');
    process.exit(1);
}

try {
    // Read the workbook
    const workbook = XLSX.readFile(filePath);

    console.log('Available sheets:', workbook.SheetNames);

    // Look for the sheet named 'ورقة1'
    const targetSheetName = 'ورقة1';

    if (!workbook.SheetNames.includes(targetSheetName)) {
        console.error(`Sheet '${targetSheetName}' not found in the Excel file.`);
        console.log('Available sheets:', workbook.SheetNames);
        process.exit(1);
    }

    console.log(`\nProcessing sheet: ${targetSheetName}`);

    const worksheet = workbook.Sheets[targetSheetName];

    // Convert sheet to JSON with array format
    const jsonData = XLSX.utils.sheet_to_json(worksheet, {
        header: 1, // Use array of arrays format
        defval: '', // Default value for empty cells
        blankrows: false // Skip blank rows
    });

    console.log(`Found ${jsonData.length} rows in ${targetSheetName}`);

    if (jsonData.length < 2) {
        console.log(`Sheet ${targetSheetName} doesn't have enough data (needs at least 2 rows)`);
        process.exit(1);
    }

    let goodTypes = [];

    // Process data rows starting from row 2 (index 1)
    for (let i = 1; i < jsonData.length; i++) {
        const row = jsonData[i];

        // Skip empty rows
        if (!row || row.length === 0 || (row[0] === '' && row[1] === '')) {
            continue;
        }

        const goodTypeName = row[0]; // Column A
        const goodTypeId = row[1];   // Column B

        // Skip rows where both name and id are empty
        if (!goodTypeName && !goodTypeId) {
            continue;
        }

        // Create good type object
        const goodType = {
            id: goodTypeId || null,
            name: goodTypeName || '',
            rowIndex: i + 1, // Excel row number (1-based)
            sheet: targetSheetName
        };

        goodTypes.push(goodType);
    }

    // Sort by ID to ensure proper ordering (handle null IDs)
    goodTypes.sort((a, b) => {
        if (a.id === null && b.id === null) return 0;
        if (a.id === null) return 1;
        if (b.id === null) return -1;
        return Number(a.id) - Number(b.id);
    });

    // Create output JSON
    const output = {
        metadata: {
            totalCount: goodTypes.length,
            extractedAt: new Date().toISOString(),
            sourceFile: filePath,
            sourceSheet: targetSheetName,
            structure: {
                columnA: 'Good Type Name',
                columnB: 'Good Type ID'
            }
        },
        goodTypes: goodTypes
    };

    // Write to JSON file
    const outputPath = 'good-types.json';
    fs.writeFileSync(outputPath, JSON.stringify(output, null, 2));

    console.log(`\n✅ Successfully extracted ${goodTypes.length} good types from Excel file`);
    console.log(`📄 Output saved to: ${outputPath}`);

    // Display a sample of the data
    console.log('\n📋 Sample of extracted data:');
    console.log(JSON.stringify(goodTypes.slice(0, 5), null, 2));

    if (goodTypes.length > 5) {
        console.log(`... and ${goodTypes.length - 5} more items`);
    }

    // Show some statistics
    const withIds = goodTypes.filter(gt => gt.id !== null).length;
    const withoutIds = goodTypes.filter(gt => gt.id === null).length;

    console.log(`\n📊 Statistics:`);
    console.log(`- Items with IDs: ${withIds}`);
    console.log(`- Items without IDs: ${withoutIds}`);
    console.log(`- Total items: ${goodTypes.length}`);

} catch (error) {
    console.error('Error processing Excel file:', error.message);
    process.exit(1);
}
