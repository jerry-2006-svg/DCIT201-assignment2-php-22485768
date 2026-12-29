 Report Exporters

The exported files are saved in the output folder.

 Why export() is final and the format methods are abstract

Every report follows the same steps: header, rows, footer. export() holds those steps and is final, so no subclass can reorder or skip them.

formatHeader() and formatRow() are abstract because the parent cannot know how each format should look. Every concrete subclass is forced to write its own. This is known as the template method pattern.

 Interface, abstract class and trait

| Part | Role in this solution |
|---|---|
| Exportable (interface) | A contract. It says what an exporter can do, with no code. saveReport() depends only on this. |
| ReportExporter (abstract class) | A shared base. It holds the title, date, footer and the export steps, and leaves the formatting to subclasses. It cannot be instantiated. |
| Timestampable (trait) | Reusable code. It adds stamp() and could be used by unrelated classes without making them share a parent. |

A class can extend only one abstract class, but it can implement several interfaces and use several traits.
