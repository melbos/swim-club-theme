import AppKit
let a = CommandLine.arguments
let img = NSImage(contentsOfFile: a[1])!
var r = NSRect(x: 0, y: 0, width: img.size.width, height: img.size.height)
let cg = img.cgImage(forProposedRect: &r, context: nil, hints: nil)!
let crop = cg.cropping(to: CGRect(x: Int(a[3])!, y: Int(a[4])!, width: Int(a[5])!, height: Int(a[6])!))!
let rep = NSBitmapImageRep(cgImage: crop)
try! rep.representation(using: .jpeg, properties: [.compressionFactor: 0.82])!.write(to: URL(fileURLWithPath: a[2]))
